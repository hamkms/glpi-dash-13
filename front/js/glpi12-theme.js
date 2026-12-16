(function (window, document) {
    'use strict';

    if (!window.Highcharts) {
        return;
    }

    var rootStyle = window.getComputedStyle(document.documentElement);
    var accent = rootStyle.getPropertyValue('--dashboard-accent').trim() || '#1f3b73';
    var text = rootStyle.getPropertyValue('--dashboard-text').trim() || '#252b36';
    var muted = rootStyle.getPropertyValue('--dashboard-muted').trim() || '#687385';
    var border = rootStyle.getPropertyValue('--dashboard-border').trim() || '#dce1e7';
    var font = rootStyle.getPropertyValue('--tblr-font-sans-serif').trim()
        || 'system-ui, -apple-system, "Segoe UI", sans-serif';
    window.Highcharts.setOptions({
        chart: {
            backgroundColor: 'transparent',
            style: {fontFamily: font}
        },
        plotOptions: {
            pie: {
                borderColor: rootStyle.getPropertyValue('--dashboard-surface').trim() || '#ffffff',
                borderWidth: 2,
                dataLabels: {style: {color: text, fontFamily: font, textOutline: 'none'}}
            },
            series: {
                animation: {duration: 300}
            }
        },
        title: {
            style: {color: text, fontFamily: font, fontSize: '14px', fontWeight: '600'}
        },
        subtitle: {
            style: {color: muted, fontFamily: font}
        },
        xAxis: {
            lineColor: border,
            tickColor: border,
            labels: {style: {color: muted, fontFamily: font}}
        },
        yAxis: {
            lineColor: border,
            tickColor: border,
            gridLineColor: border,
            labels: {style: {color: muted, fontFamily: font}},
            title: {style: {color: muted, fontFamily: font}}
        },
        legend: {
            itemStyle: {color: text, fontFamily: font, fontWeight: '400'},
            itemHoverStyle: {color: accent}
        },
        tooltip: {
            borderColor: border,
            backgroundColor: '#ffffff',
            style: {color: text, fontFamily: font}
        }
    });
}(window, document));
