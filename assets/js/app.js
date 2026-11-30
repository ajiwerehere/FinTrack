const chartTextColor = "#8b98aa";
const chartGridColor = "#263244";

// Mengambil data dari PHP
const data = window.fintrackData;

// Cash Flow Chart
const cashflowCanvas = document.getElementById("cashflowChart");

if (cashflowCanvas) {
    new Chart(cashflowCanvas, {
        type: "bar",

        data: {
            labels: data.cashflowLabels,

            datasets: [
                {
                    label: "Income",
                    data: data.cashflowIncome,
                    backgroundColor: "#39d98a",
                    borderRadius: 5
                },
                {
                    label: "Expense",
                    data: data.cashflowExpense,
                    backgroundColor: "#ff6b81",
                    borderRadius: 5
                }
            ]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    labels: {
                        color: "#f1f5f9"
                    }
                }
            },

            scales: {
                x: {
                    ticks: {
                        color: "#8b98aa"
                    },
                    grid: {
                        display: false
                    }
                },

                y: {
                    beginAtZero: true,
                    ticks: {
                        color: "#8b98aa"
                    },
                    grid: {
                        color: "#263244"
                    }
                }
            }
        }
    });
}


// =========================
// CATEGORY CHART
// =========================

const categoryCanvas = document.getElementById("categoryChart");

if (categoryCanvas) {
    new Chart(categoryCanvas, {
        type: "doughnut",

        data: {
            labels: data.categoryLabels,

            datasets: [{
                data: data.categoryValues,

                backgroundColor: [
                    "#39d98a",
                    "#60a5fa",
                    "#fbbf24",
                    "#ff6b81",
                    "#a78bfa",
                    "#22d3ee",
                    "#fb923c"
                ],

                borderWidth: 0
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    position: "bottom",
                    labels: {
                        color: "#f1f5f9",
                        padding: 15
                    }
                }
            }
        }
    });
}

// =============================
// FINANCIAL ANALYTICS
// =============================

const analyticsData = window.analyticsData;

// Monthly Cashflow Chart
const analyticsCashflow = document.getElementById(
    "analyticsCashflowChart"
);

if (analyticsCashflow && analyticsData) {

    new Chart(analyticsCashflow, {
        type: "bar",

        data: {
            labels: analyticsData.monthlyLabels,

            datasets: [
                {
                    label: "Income",
                    data: analyticsData.monthlyIncome,
                    backgroundColor: "#39d98a",
                    borderRadius: 5
                },
                {
                    label: "Expense",
                    data: analyticsData.monthlyExpense,
                    backgroundColor: "#ff6b81",
                    borderRadius: 5
                }
            ]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    labels: {
                        color: "#f1f5f9"
                    }
                }
            },

            scales: {
                x: {
                    ticks: {
                        color: "#8b98aa"
                    },
                    grid: {
                        display: false
                    }
                },

                y: {
                    beginAtZero: true,
                    ticks: {
                        color: "#8b98aa"
                    },
                    grid: {
                        color: "#263244"
                    }
                }
            }
        }
    });

}


// Expense Breakdown Chart
const analyticsCategory = document.getElementById(
    "analyticsCategoryChart"
);

if (analyticsCategory && analyticsData) {

    new Chart(analyticsCategory, {
        type: "doughnut",

        data: {
            labels: analyticsData.categoryLabels,

            datasets: [{
                data: analyticsData.categoryValues,

                backgroundColor: [
                    "#39d98a",
                    "#60a5fa",
                    "#fbbf24",
                    "#ff6b81",
                    "#a78bfa",
                    "#22d3ee",
                    "#fb923c"
                ],

                borderWidth: 0
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    position: "bottom",

                    labels: {
                        color: "#f1f5f9",
                        padding: 15
                    }
                }
            }
        }
    });

}