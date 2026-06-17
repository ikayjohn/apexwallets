const elements = {
  amountBtc: document.getElementById("dash-amount-btc"),
  usdPreview: document.getElementById("dash-usd-preview"),
  feePreview: document.getElementById("dash-fee-preview"),
  feeUsd: document.getElementById("dash-fee-usd"),
  buyAmount: document.getElementById("dash-buy-amount"),
  copyAddress: document.getElementById("dash-copy-address"),
  walletAddress: document.getElementById("dash-wallet-address"),
  walletQr: document.getElementById("dash-wallet-qr"),
  toggleBalance: document.getElementById("dash-toggle-balance"),
  statAvailable: document.getElementById("dash-stat-available"),
  transferTabs: Array.from(document.querySelectorAll("[data-dash-tab]")),
  tabPanels: {
    send: document.getElementById("dash-tab-send"),
    receive: document.getElementById("dash-tab-receive"),
    buy: document.getElementById("dash-tab-buy")
  },
  timeTabs: Array.from(document.querySelectorAll("[data-dash-range]")),
  chartArea: document.getElementById("dash-chart-area"),
  chartLine: document.getElementById("dash-chart-line"),
  chartMin: document.getElementById("dash-chart-min"),
  chartMax: document.getElementById("dash-chart-max"),
  chartCurrent: document.getElementById("dash-chart-current"),
  chartShell: document.getElementById("dash-chart-shell"),
  exportBtn: document.getElementById("dash-export-btn"),
  exportMenu: document.getElementById("dash-export-menu"),
  amountChips: Array.from(document.querySelectorAll(".dash-amount-chip"))
};

function formatUsd(value) {
  return new Intl.NumberFormat("en-US", {
    style: "currency", currency: "USD", maximumFractionDigits: 2
  }).format(value);
}

function formatBtc(value) {
  return `${value.toFixed(8)} BTC`;
}

function estimateNetworkFee(btcAmount) {
  if (btcAmount <= 0) return 0.000008;
  return Math.max(0.000008, Math.min(0.00015, btcAmount * 0.0012));
}

function updateSendPreview() {
  if (!elements.amountBtc || !elements.usdPreview) return;
  const btcAmount = Number(elements.amountBtc.value) || 0;
  const rate = window.walletConfig.btcRate || 0;
  elements.usdPreview.textContent = formatUsd(btcAmount * rate);

  if (elements.feePreview) {
    const fee = estimateNetworkFee(btcAmount);
    elements.feePreview.textContent = `~ ${formatBtc(fee)}`;
    if (elements.feeUsd) {
      elements.feeUsd.textContent = `≈ ${formatUsd(fee * rate)}`;
    }
  }
}

function updateBuyChips() {
  if (!elements.amountChips.length || !elements.buyAmount) return;
  elements.amountChips.forEach(chip => {
    chip.addEventListener("click", () => {
      elements.amountChips.forEach(c => c.classList.remove("selected"));
      chip.classList.add("selected");
      const amount = chip.dataset.amount;
      if (amount && elements.buyAmount) {
        elements.buyAmount.value = amount;
      }
    });
  });
  elements.buyAmount.addEventListener("input", () => {
    elements.amountChips.forEach(c => c.classList.remove("selected"));
  });
}

function setActiveTransferTab(tabName) {
  if (!elements.transferTabs.length) return;
  elements.transferTabs.forEach(btn => {
    const isActive = btn.dataset.dashTab === tabName;
    btn.classList.toggle("active", isActive);
    btn.setAttribute("aria-pressed", String(isActive));
  });
  Object.keys(elements.tabPanels).forEach(key => {
    const panel = elements.tabPanels[key];
    if (panel) panel.classList.toggle("active", key === tabName);
  });
}

function initTransferTabs() {
  if (!elements.transferTabs.length) return;

  const hashToTab = { "#send-panel": "send", "#receive-panel": "receive", "#wallet-address": "receive", "#buy-panel": "buy" };

  const syncFromHash = () => {
    const nextTab = hashToTab[window.location.hash] || "send";
    setActiveTransferTab(nextTab);
  };

  elements.transferTabs.forEach(btn => {
    btn.addEventListener("click", () => {
      setActiveTransferTab(btn.dataset.dashTab || "send");
    });
  });

  window.addEventListener("hashchange", syncFromHash);
  syncFromHash();
}

function renderPriceRange(rangeKey) {
  const ranges = window.walletConfig.priceRanges || {};
  const range = ranges[rangeKey];
  if (!range || !elements.chartArea || !elements.chartLine) return;

  elements.chartArea.setAttribute("d", `M 0 100 L ${range.path} L 100 100 Z`);
  elements.chartLine.setAttribute("points", range.path);

  if (elements.chartMin) elements.chartMin.textContent = formatUsd(Number(range.min) || 0);
  if (elements.chartMax) elements.chartMax.textContent = formatUsd(Number(range.max) || 0);
  if (elements.chartCurrent) elements.chartCurrent.textContent = formatUsd(Number(range.current) || 0);

  elements.timeTabs.forEach(btn => {
    const isActive = btn.dataset.dashRange === rangeKey;
    btn.classList.toggle("active", isActive);
  });
}

function initPriceChart() {
  if (!elements.timeTabs.length) return;
  const initial = window.walletConfig.initialPriceRange || elements.timeTabs[0].dataset.dashRange;
  renderPriceRange(initial);

  elements.timeTabs.forEach(btn => {
    btn.addEventListener("click", () => {
      renderPriceRange(btn.dataset.dashRange || initial);
    });
  });
}

async function copyAddress() {
  try {
    await navigator.clipboard.writeText(window.walletConfig.walletAddress);
    elements.copyAddress.textContent = "Copied";
    setTimeout(() => { elements.copyAddress.textContent = "Copy address"; }, 2000);
  } catch {
    elements.copyAddress.textContent = "Copy address";
  }
}

function renderQrCode() {
  if (!elements.walletQr || typeof QRCode === "undefined") return;
  elements.walletQr.innerHTML = "";
  new QRCode(elements.walletQr, {
    text: window.walletConfig.walletAddress,
    width: 160,
    height: 160,
    colorDark: "#0a0b0d",
    colorLight: "#ffffff",
    correctLevel: QRCode.CorrectLevel.M
  });
}

function parseLocalDateTime(value) {
  if (!value) return null;
  const normalized = value.includes("T") ? value : value.replace(" ", "T");
  const date = new Date(normalized);
  return Number.isNaN(date.getTime()) ? null : date;
}

function formatLocalDateTime(date) {
  return new Intl.DateTimeFormat(undefined, { dateStyle: "medium", timeStyle: "short" }).format(date);
}

function localizeTimestamps() {
  document.querySelectorAll("[data-local-datetime]").forEach(el => {
    const date = parseLocalDateTime(el.dataset.localDatetime || "");
    if (date) el.textContent = formatLocalDateTime(date);
  });
  document.querySelectorAll("[data-local-epoch]").forEach(el => {
    const epoch = Number(el.dataset.localEpoch || "");
    if (Number.isFinite(epoch)) {
      el.textContent = `Updated ${formatLocalDateTime(new Date(epoch * 1000))}`;
    }
  });
}

function updateDeviceInfo() {
  const el = document.getElementById("dash-device-info");
  if (!el) return;
  const tz = Intl.DateTimeFormat().resolvedOptions().timeZone || "Local time";
  const now = formatLocalDateTime(new Date());
  el.innerHTML = `${el.textContent}<br>${now}<br>${tz}`;
}

function toggleBalanceVisibility() {
  if (!elements.toggleBalance) return;
  const isHidden = elements.toggleBalance.getAttribute("aria-pressed") === "true";
  const nextHidden = !isHidden;
  elements.toggleBalance.setAttribute("aria-pressed", String(nextHidden));
  elements.toggleBalance.textContent = nextHidden ? "Show balance" : "Hide balance";
  document.querySelectorAll("[data-dash-sensitive]").forEach(el => {
    if (nextHidden) {
      el.dataset.visible = el.innerHTML;
      el.innerHTML = "********";
    } else {
      el.innerHTML = el.dataset.visible || "";
    }
  });
}

function initExportMenu() {
  if (!elements.exportBtn || !elements.exportMenu) return;
  elements.exportBtn.addEventListener("click", (e) => {
    e.stopPropagation();
    const isOpen = elements.exportMenu.style.display === "block";
    elements.exportMenu.style.display = isOpen ? "none" : "block";
  });
  document.addEventListener("click", () => {
    if (elements.exportMenu) elements.exportMenu.style.display = "none";
  });
}

function initUserMenu() {
  var btn = document.getElementById("user-menu-btn");
  var menu = document.getElementById("user-dropdown");
  if (!btn || !menu) return;
  btn.addEventListener("click", function (e) {
    e.stopPropagation();
    var open = menu.classList.toggle("open");
    btn.setAttribute("aria-expanded", String(open));
  });
  document.addEventListener("click", function () {
    menu.classList.remove("open");
    btn.setAttribute("aria-expanded", "false");
  });
}

function init() {
  initUserMenu();
  if (elements.amountBtc && elements.usdPreview) {
    updateSendPreview();
    elements.amountBtc.addEventListener("input", updateSendPreview);
  }
  if (elements.copyAddress) {
    elements.copyAddress.addEventListener("click", copyAddress);
  }
  if (elements.toggleBalance) {
    elements.toggleBalance.addEventListener("click", toggleBalanceVisibility);
  }
  renderQrCode();
  initTransferTabs();
  initPriceChart();
  localizeTimestamps();
  updateDeviceInfo();
  updateBuyChips();
  initExportMenu();
}

init();
