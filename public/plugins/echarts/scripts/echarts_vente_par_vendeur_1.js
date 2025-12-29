console.log("Script Vente Par Vendeur du Mois Ok");

var date = new Date();
// Recuperation de l'annee courante
var currentyear = date.getFullYear();
// Recuperation du mois courant
var currentmonth = date.getMonth();

// fonction pour avoir le dernier jour du mois
const lastday = function(y, m) {
    return new Date(y, m + 1, 0).getDate();
}

// Recuperation date de debut
var datedeb = currentyear + "-" + (currentmonth + 1) + "-01";
// Recuperation date de fin
var datefin = currentyear + "-" + (currentmonth + 1) + "-" + lastday(currentyear, currentmonth);

// console.log("Date de Debut: " + datedeb);
// console.log("Date de Fin: " + datefin);

// Recuperation des donnees notamment les ventes par vendeurs
$.ajax({
    type: "GET",
    url: "https://" + host + "/admin/venteByVendeur",
    data: { ddeb: datedeb, dfin: datefin },
    dataType: "json",
    success: function(response) {
        // console.log(response.data[0].firstname);
        // console.log(response.data[1].firstname);
        // console.log(response.data[2].firstname);
        // console.log(typeof response.data[0]);
        // constituer un tableau d'objet nom-valeur (nom Vendeur + Total Vente)
        console.log(typeof response.data);

        if (response.data != undefined) {
            var myresponse = makeObj(response.data);

            // console.log(myresponse);
            var id = 'venteVendeur';
            makeChart(myresponse, id, 'Vente Par Vendeur');
        }
    }
});

// Mise en Place de la variable a passer dans le camembert
function makeObj(array) {
    var tab = [];

    // console.log(array)

    for (var index = 0; index < array.length; index++) {
        var element = array[index];
        var obj = {};
        // console.log(element.firstname);
        // console.log(index);

        obj.name = element.firstname;
        obj.value = element.total;

        tab[index] = obj;
    }

    return tab;
}

// Mise en place du Camembert
function makeChart(array, id, title) {

    var echartElemPie = document.getElementById(id);

    if (echartElemPie) {
        var echartPie = echarts.init(echartElemPie);
        echartPie.setOption({
            color: ['#62549c', '#7566b5', '#7d6cbb', '#8877bd', '#9181bd', '#6957af'],
            tooltip: {
                show: true,
                backgroundColor: 'rgba(0, 0, 0, .8)'
            },
            series: [{
                name: title,
                type: 'pie',
                radius: '60%',
                center: ['50%', '50%'],
                data: array,
                itemStyle: {
                    emphasis: {
                        shadowBlur: 10,
                        shadowOffsetX: 0,
                        shadowColor: 'rgba(0, 0, 0, 0.5)'
                    }
                }
            }]
        });

        $(window).on('resize', function() {
            setTimeout(function() {
                echartPie.resize();
            }, 500);
        });
    }
    // line charts

}