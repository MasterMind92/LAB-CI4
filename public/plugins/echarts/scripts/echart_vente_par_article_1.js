console.log("Script Vente Par Article Ok");

// var datec = new Date();
// var currentyear = datec.getFullYear();
// var currentmonth = datec.getMonth();

// Recuperation des donnees notamment les ventes par vendeurs
$.ajax({
    type: "GET",
    url: "https://" + host + "/admin/ventebyarticlejson",
    data: { ddeb: datedeb, dfin: datefin },
    dataType: "json",
    success: function(response) {

        console.log(response);
        // console.log(response.data[0].firstname);
        // console.log(response.data[1].firstname);
        // console.log(response.data[2].firstname);
        // console.log(typeof response.data[0]);
        // constituer un tableau d'objet nom-valeur (nom Vendeur + Total Vente)
        if (response.data != undefined) {

            var myresponse = makeObjCat(response.data);

            console.log(myresponse);

            var id = 'venteArticle';

            makeChart(myresponse, id, 'Vente Par Article');
        }
    }
});