// BARRE DE NAVIGATION 
const liens=document.querySelectorAll("nav div ul li");
liens.forEach(lien=>
{
 lien.addEventListener("click",()=>
{
    liens.forEach(lien1=>{
      lien1.classList.remove("lien");
    })
    lien.classList.add("lien")
})
}
);
// FIN BARRE DE NA VIGATION

// MENU BURGER
const burger=document.querySelector(".fa-bars");
const menu=document.querySelector("nav .div2");
burger.addEventListener("click",()=>
{
   setTimeout(() => {
    burger.classList.toggle("transform");
     menu.classList.toggle("visible");
   }, 50);
})
// FIN MENU BURGER

// SESSION PROFIL
let profil=document.querySelector(".profil1");
let user=document.querySelector(".fa-user");
user.addEventListener("click",()=>
{
   profil.classList.toggle("d-none");
   user.classList.toggle("fa-user-color");
});

// let shopping=document.querySelector(".fa-shopping-cart");
// let research=document.querySelector(".fa-search");
// let table=[shopping,research];
// table.forEach(element=>{
//   element.addEventListener('over',()=>{
//     element.classList.toggle("fa-user-color-special");
//   })
// })
// FIN SESSION PROFIL

// ****************DEBUT ALERT************** //
   let nav=document.querySelectorAll(".alert");
   document.addEventListener("DOMContentLoaded",()=>{
   const url= new URL(window.location);
   setTimeout(() => {
         for(let i of nav){
   i.classList.add("d-none");
   url.searchParams.delete("active");
   window.history.replaceState({},"",url);
   }
   },6000);
   
   });
// ****************FIN ALERT************** //

// ************DEBUT GET PRODUCTS***********************//
async function getProduct(id_commande){
let requete = await fetch(`https://lekeufack.free.nf/E_COMMERCE/ADMIN/CONTROLLER/commandeController.php?action=getProducts&id_commande=${id_commande}`);
if(requete.status==200){
   datas = await requete.json(); 
let tbody=document.querySelector(".tbody1");
tbody.textContent="";
if(datas.length!=0){
   let total=0;
for(let element of datas){
   if(element !=""){
      tbody.innerHTML+=`
      <tr>
      <td><img src="https://lekeufack.free.nf/E_COMMERCE/ADMIN/FILES/${element.photo}" class="img img-rounded w-25 h-25" style="width:80px !important;height:70px !important;"/></td>
      <td class="pt-4">${element.nom}</td>
      <td class="pt-4">${element.nom_sous_categorie}</td>
      <td class="pt-4">${element.quantite}</td>
      <td class="pt-4 text-nowrap">${parseInt(element.prix_produit).toLocaleString('fr-FR')} FCFA</td>
      <td class="pt-4 text-nowrap">${parseInt(element.prix_produit * element.quantite).toLocaleString()} FCFA</td>
      </tr> `;
      total+=parseInt(element.prix_produit * element.quantite,10);
   }
  }
  tbody.innerHTML+=`
                 <tr class=text-center>
                 <td colspan="5" ><strong class="text-success text-nowrap">TOTAL GENERAL</strong></td>
                 <td><strong class="text-success text-nowrap">${total.toLocaleString('fr-FR')} FCFA</strong></td>
                 </tr>
                   `
  }else{
   tbody.innerHTML=`       
         <tr>
           AUCUN PRODUIT CHOISIE POUR CETTE COMMANDE
         </tr>
         `
  }
 }
}
// ************FIN GET PRODUCTS***********//
// ************Fermer GET PRODUCTS clients***********************//
function closeBody(){
   let tbody=document.querySelector(".tbody1");
   tbody.textContent="";
}

//************Fin fermer get prdoducts clients */

//***************DEBUT desactivedDisabled()************//

let allDeleteParticular=Array.from(document.querySelectorAll(".deleteParticular"));
let allUpdateParticular=Array.from(document.querySelectorAll(".updateParticular"));
let allSubmitParticular=Array.from(document.querySelectorAll(".submitParticular"));
let allQuantiteParticular=Array.from(document.querySelectorAll(".quantiteParticular"));
if(!allDeleteParticular || !allUpdateParticular || !allSubmitParticular){
// console.log("merci");
}else{
// console.log((allDeleteParticular));
// console.log(typeof(allSubmitParticular));
// console.log(typeof(allUpdateParticular));
allUpdateParticular.forEach((element)=>
{
 element.addEventListener("click",()=>
{
   element.disabled=true;
   index=allUpdateParticular.indexOf(element);
   allDeleteParticular[index].disabled=false;
   allSubmitParticular[index].disabled=false;
   allQuantiteParticular[index].removeAttribute("readonly");
})  
})
}

//*************FIN DISABLED*********//

//***********debut loader *******//
function getLoader(){
let nom=document.querySelector("#nom").value;
let email=document.querySelector("#email").value;
let telephone=document.querySelector("#telephone").value;
let zone_livraison=document.querySelector("#zone_livraison").value;
let adresse_livraison_commande=document.querySelector("#adresse_livraison_commande").value;
if(!nom || !email || !telephone || !zone_livraison || !adresse_livraison_commande){
   alert("Veuillez remplir tous les champs");
}else{
     document.querySelector(".loader-unique").classList.remove("d--none");
}
}

//**********FIN LOADER***********/

//********FONCTION RESEARCH **//
async function searchProduct( valeur){
let result=document.querySelector("#results"); 
let query=(valeur).trim();
result.innerHTML=" ";
let request=null;
if(query==""){
}else{
    request=fetch("https://lekeufack.free.nf/E_COMMERCE/ADMIN/CONTROLLER/produitController.php?action=research&q=" + encodeURIComponent(query));
     request.then(async(request)=>{
      response = await request.json();
      result.innerHTML=" ";
      if(response!=null && Array.from(response).length>0){
 for(let element of response){
              result.innerHTML+=`
                    <form class="card" method="POST" action="https://lekeufack.free.nf/E_COMMERCE/ADMIN/CONTROLLER/produitController.php?action=ajoutpanier&recherche=true">
                        <img src="https://lekeufack.free.nf/E_COMMERCE/ADMIN/FILES/${element.photo}" class="promo-img" alt="Promo 1">
                        <h5>${element.nom}</h5>
                    <input type="hidden" name="id_produit" value=`+element.id_produit+`>
                        <p class="new-price">`+parseInt(element.prix_produit,10).toLocaleString("fr-FR")+` FCFA</p>
                        <label for="quantite"  class="form-label">Quantite</label>
                        <input type="number" name="quantite" min="1" max="100" class="form-control border border-1 border-primary" required placeholder="Entrer une quantite">
                        <button class="btne">Ajouter au panier</button>
                    </form> `
    }
}else{
     result.innerHTML=`<div class="text-center fs-5 py-3 w-75 mx-auto mb-3  border border-1 border-info rounded-4 my-auto">
                       <div class="text-dark text-center fw-2 mx-auto">Aucun produit ne correspond à votre recherche</div>
                      </div>
                     `;
}
     }).catch((error)=>{
      console.log("la requete a echouée"+error);
       });           
}

}
//********END FINCTION RESAERCH */