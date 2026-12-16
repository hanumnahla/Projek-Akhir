/**
 * Theme: Unikit - Responsive Bootstrap 5 Admin Dashboard
 * Author: Mannatthemes
 * Analytics Dashboard Js
 */

var options = {
    series: [
        {
            name: "Event",
            type: "column",
            data: window.eventData,
        },
        {
            name: "Pendaftaran",
            type: "line",
            data: window.registrationData,
        },
    ],
    chart: {
        height: 260,
        type: "line",
        toolbar: {
            show: false,
        },
    },
    plotOptions: {
        bar: {
            horizontal: false,
            columnWidth: "30%",
        },
    },
    stroke: {
        width: [0, 2],
    },

    dataLabels: {
        enabled: true,
        enabledOnSeries: [1],
        style: {
            colors: ["rgba(255, 255, 255, .6)"],
        },
        background: {
            enabled: true,
            foreColor: "#b2bdcc",
            padding: 4,
            borderRadius: 2,
            borderWidth: 1,
            borderColor: "#b2bdcc",
            opacity: 0.9,
        },
    },
    colors: ["#a4b1c3", "#6f7b8b"],
    xaxis: {
        categories: window.chartLabels,
    },
    yaxis: {
        min: 0,
        max: 20,
        tickAmount: 5,
        forceNiceScale: false,
        labels: {
            formatter: function (value) {
                return Math.round(value);
            },
        },
    },
    grid: {
        row: {
            colors: ["transparent", "transparent"], // takes an array which will be repeated on columns
            opacity: 0.2,
        },
        strokeDashArray: 2.5,
    },
};

var chartMainElement = document.querySelector("#ana_dash_1");

if (chartMainElement) {
    var chartMain = new ApexCharts(chartMainElement, options);
    chartMain.render();
}

// Konfigurasi Sparkline Dashboard
function createSparkline(selector, data, color) {
    var options = {
        chart: {
            type: "area",
            height: 50,
            sparkline: {
                enabled: true,
            },
        },
        stroke: {
            curve: "smooth",
            width: 2,
        },
        fill: {
            opacity: 1,
            gradient: {
                shade: "#2c77f4",
                type: "horizontal",
                shadeIntensity: 0.5,
                inverseColors: true,
                opacityFrom: 0.1,
                opacityTo: 0.1,
                stops: [0, 80, 100],
                colorStops: [],
            },
        },
        series: [
            {
                data: data,
            },
        ],
        yaxis: {
            min: 0,
        },
        colors: [color],
        tooltip: {
            show: false,
        },
    };

    var element = document.querySelector(selector);

    if (element) {
        new ApexCharts(element, options).render();
    }
}

// Total Event
createSparkline(
    "#dash_spark_1",
    window.eventData || [],
    "rgba(252, 122, 49, .1)",
);

// Total Peserta
createSparkline(
    "#dash_spark_2",
    window.participantData || [],
    "rgba(34, 183, 131, .1)",
);

// Total Pendaftaran
createSparkline(
    "#dash_spark_3",
    window.registrationData || [],
    "rgba(253, 60, 151, .1)",
);

// Total Pendapatan
createSparkline(
    "#dash_spark_4",
    window.revenueMonthlyData || [],
    "rgba(23, 97, 253, .1)",
);

// Total Kehadiran
createSparkline(
    "#dash_spark_5",
    window.attendanceData || [],
    "rgba(111, 123, 139, .1)",
);
// Revenue by Event Category

var revenueOptions = {
    chart: {
        height: 255,
        type: "donut",
    },
    plotOptions: {
        pie: {
            donut: {
                size: "75%",
            },
        },
    },
    dataLabels: {
        enabled: false,
    },

    stroke: {
        show: true,
        width: 2,
        colors: ["transparent"],
    },

    series: window.revenueData || [],
    legend: {
        show: true,
        position: "bottom",
        horizontalAlign: "center",
        verticalAlign: "middle",
        floating: false,
        fontSize: "13px",
        offsetX: 0,
        offsetY: 0,
    },
    labels: window.revenueLabels || [],
    colors: ["#2a76f4", "rgba(42, 118, 244, .5)", "rgba(42, 118, 244, .18)"],

    responsive: [
        {
            breakpoint: 600,
            options: {
                plotOptions: {
                    donut: {
                        customScale: 0.2,
                    },
                },
                chart: {
                    height: 240,
                },
                legend: {
                    show: false,
                },
            },
        },
    ],
    tooltip: {
        y: {
            formatter: function (val) {
                return "Rp " + new Intl.NumberFormat("id-ID").format(val);
            },
        },
    },
};

var revenueElement = document.querySelector("#ana_device");

if (revenueElement) {
    var revenueChart = new ApexCharts(revenueElement, revenueOptions);
    revenueChart.render();
}
