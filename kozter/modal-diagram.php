<!DOCTYPE html>
<html lang="hu">

	<head>
<script type="text/javascript" src="//code.jquery.com/jquery-1.9.1.js"></script>

<script type='text/javascript'>//<![CDATA[

$(function () {
    $('#container').highcharts({
        chart: {
            type: 'line'
        },
        title: {
            text: 'Összesítõ diagram'
        },
        subtitle: {
            text: 'Ellátott ügyfelek helyszín alapján'
        },
        xAxis: {
            categories: [
        
'Ond vezér és Kós Károly út',
'Tas vezér út 2 mögött',
'1-es út melletti garázssor mögött',
'Vasútállomás',
'EON kerítés melletti csövek',
'Tesco mögötti csövek',
'APEH mellett',
'Május 1 park pince',
'Lukoil-lal szembeni csövek',
'Ady Endre és a patak között',
'Erdész úti garázssor',
'InterSpar mögötti csövek',
'Materiál területe',
'M1 felhajtó mellett',
'Gál István ltp. garázssor',
'M1 híd alatt',
'Erdész út 7',
'Posta út pince',
'Táncsics út PV épületei',
'Alsógallai vasútállomás',
'MÁV szálló mögötti terület',
'Teajárat',
'Bárdos gimnázium mellett',
'Helyszínhez nem köthetõ'


            ],
            crosshair: true
        },
        yAxis: {
            min: 0,
            title: {
                text: 'Ellátott (fõ)'
            }
        },
        tooltip: {
            headerFormat: '<span style="font-size:10px">{point.key}</span><table>',
            pointFormat: '<tr><td style="color:{series.color};padding:0">{series.name}: </td>' +
                '<td style="padding:0"><b>{point.y:.0f} fõ</b></td></tr>',
            footerFormat: '</table>',
            shared: true,
            useHTML: true
        },
        plotOptions: {
            line: {
                dataLabels: {
                    enabled: true
                },
                enableMouseTracking: false
            }
        },
        series: [{
            name: 'Rendõrkapitányság',
            data: [12,1,1,47,0,12,5,0,5,0,1,3,2,3,0,2,11,0,2,1,1,0,0,9]

        }, {
            name: 'Közterület-felügyelet',
            data: [8,2,1,19,2,14,7,0,8,3,3,4,0,2,3,3,11,3,12,7,9,0,2,2]

        }, {
            name: 'USZSE',
            data: [2,16,27,43,14,13,5,21,13,14,7,10,13,5,10,4,25,6,6,3,0,36,0,86]

        }]
    });
});
//]]> 


</script>
</head>

<body >
<script src="assets/js/highcharts.js"></script>
<script src="https://code.highcharts.com/modules/exporting.js"></script>
				
<div id="container" style="width: 95%; height: 900px; margin: 0 auto"></div>
		
</body>
</html>