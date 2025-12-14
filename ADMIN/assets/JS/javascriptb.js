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

    // fonction1
        let nav=document.querySelectorAll(".alert");
         document.addEventListener("DOMContentLoaded",()=>{
      const url=new URL(window.location);
        setTimeout(() => {
             for(let i of nav){
        i.classList.add("d-none");
         url.searchParams.delete("active");
   window.history.replaceState({},"",url);
         }
        },2000);
         
         });
         
         function transform(element){
          table=[];
          for(let elt of element){
            table.push(elt); 
          }
          return table;
         }
         //end  fonction1

        //  *********Fonction2*******************//
       async function action(action=0,id_produit,type){
let actived=transform(document.querySelectorAll(".btn-actived"));
let desactived=transform(document.querySelectorAll(".btn-desactived"));
let status=transform(document.querySelectorAll(".status"));
    if(action=="ACTIVE"){
      let request = await fetch(`https://lekeufack.free.nf/E_COMMERCE/ADMIN/CONTROLLER/produitController.php?action=actived&id_produit=${id_produit}`);
      if(request.status==200){
          for(let element of actived){
      element.addEventListener("click",()=>{
         element.disabled=true;
         index=actived.indexOf(element);
         desactived[index].disabled=false;
         status[index].textContent="ACTIF"

      })
     }
      }else{
        alert("merci de m'avoir prevenu");
      }
     
    }else{
      let requete = await  fetch(`https://lekeufack.free.nf/E_COMMERCE/ADMIN/CONTROLLER/produitController.php?action=desactived&id_produit=${id_produit}`);
      if(requete.status==200){
            for(let element of desactived){
      element.addEventListener("click",()=>{
         element.disabled=true;
          index=desactived.indexOf(element);
          actived[index].disabled=false;
         status[index].textContent="INACTIF";

      })
     }
      }else{
        alert("merci de prevenir");
      }
    }
 }  
 
 //  *********END Fonction2*******************//

 //  *********Fonction3*******************//

function infoModal(nom,sous_categorie,statut,quantite_stock,id_produit){
  let input_nom=document.querySelector("#nom");
  let input_sous_categorie=document.querySelector("#sous_categorie");
  let input_status=document.querySelector("#statut");
  let input_quantite=document.querySelector("#quantite_disponible");
  let input_id=document.querySelector("#id_produit");
   
   input_nom.value=nom;
   input_sous_categorie.value=sous_categorie;
   input_status.value=statut;
   input_quantite.value=quantite_stock;
   input_id.value=id_produit;
}


 //  *********end Fonction3*******************//


 // ************GET Imge***********//
 function getImage(){
let image=document.querySelector(".imageb")
let img=document.querySelector(".imagep").files[0];
image.textContent="";
let url = URL.createObjectURL(img);
// image.setAttribute("src")=`<img src="${url}" alt=voiture class="w-50"`;
let img1=document.createElement("img");
    img1.src=url;
    img1.setAttribute('class',"w-25 img-fluid rounded-2 img-thumbnail pb-1");
    img1.setAttribute('style',"witdh=40px;height=40px;");
    image.appendChild(img1);
   URL.revokeObjectURL();
} 

function getSelect(){
let categorie=document.querySelector("#categorie");
let value=categorie.value;
let allselect=document.querySelector(".allselect").children;
let cat1=document.querySelector(".sous_categorie1");
let cat2=document.querySelector(".sous_categorie2");
let cat3=document.querySelector(".sous_categorie3");
let cat4=document.querySelector(".sous_categorie4");
    for(let element of allselect){
        element.classList.add("d-none");
    }
    if(value==1){
     cat1.classList.remove("d-none");
    }
    if(value==2){
    cat2.classList.remove("d-none"); 
    }
   if(value==3){
    cat3.classList.remove("d-none"); 
    } 
    if(value==4){
    cat4.classList.remove("d-none"); 
    }
}
  
//***************end get image***********************/