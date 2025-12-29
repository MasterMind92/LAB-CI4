console.log("Script Vente Par Categorie Ok");

var datec = new Date();
var currentyear = datec.getFullYear();
var currentmonth = datec.getMonth();

// Recuperation des donnees notamment les ventes par vendeurs
// url: "http://" + host + "/admin/ventebycategorie",
$.ajax({
    type: "GET",
    url: "https://" + host + "/admin/ventebycategorie",
    data: { ddeb: datedeb, dfin: datefin },
    dataType: "json",
    success: function(response) {

        // console.log(response);
        // console.log(response.data[0].firstname);
        // console.log(response.data[1].firstname);
        // console.log(response.data[2].firstname);
        // console.log(typeof response.data[0]);
        // constituer un tableau d'objet nom-valeur (nom Vendeur + Total Vente)
        if (response.data != undefined) {

            var myresponse = makeObjCat(response.data);

            // console.log(myresponse);
            var id = 'venteCategories';
            makeChart(myresponse, id, 'Vente Par Categorie');
        }
    }
});

// Mise en Place de la variable a passer dans le camembert
function makeObjCat(array) {
    var tab = [];

    for (var index = 0; index < array.length; index++) {
        var element = array[index];
        var obj = {};
        // console.log(element.firstname);
        // console.log(index);

        obj.name = element.label;
        obj.value = element.total;

        tab[index] = obj;
    }

    return tab;
}