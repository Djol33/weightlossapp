let form_search = document.querySelector("#search")
let order_by = document.querySelector("#order_by");
order_by.addEventListener("change", function(){
    page = 1;
    dohvatiJson();
    
})
form_search.addEventListener("input" ,function(){
    page = 1;
    dohvatiJson()

})

var page=1;
function dohvatiJson(){
    let xhr = new XMLHttpRequest();
    let url = new URL(window.location.href);
 

    
    
 
 
    xhr.open("GET", `svireceptijson?keyword=${form_search.value}&order_by=${order_by.value}&page=${(page?page:1)}`);
    xhr.onreadystatechange = function(){
        if(xhr.status==200 && xhr.readyState ==4){
            try{
                let res = JSON.parse(xhr.responseText);
                console.log(res)
                console.log(page)
                let card_holder = document.querySelector("#recepti")
                card_holder.innerHTML=""
                if(res["rec"].length){
                    res["rec"].forEach(e=>{
                        let card_recept = document.createElement("div")
                        card_recept.classList.add("card_recept");
                        let recept_image = document.createElement("div")
                        recept_image.classList.add("recept_image");
                        recept_image.style.backgroundImage  = "url("+e.image+")";
                        card_recept.appendChild(recept_image);
                        let a = document.createElement("a")
                        a.href='recept?id='+e.id;
                        let h2 = document.createElement("h2")
                        h2.innerHTML = e.name;
                        a.appendChild(h2);
                        card_recept.appendChild(a)
     
                        card_holder.appendChild(card_recept);
    
                    });

                    if(res["rows"] > 1){
                        if(document.querySelector("#pagination")){
                            (document.querySelector("#pagination").remove())
                        }
                        let wrapper = document.querySelector("#svi_recepti");
                        let pagination = document.createElement("div");
                        pagination.id = "pagination"
                        if(page<7){
                            for(let i = 1;  i<=res['rows'] && i < 7;i++){

                                let link = document.createElement("p")
                                link.setAttribute("data-link", i )
                                link.innerHTML=i;
                                if(page == i){
                                    link.classList.add("active");
                                }
                                link.addEventListener("click", function(){
               
                                    page=this.getAttribute("data-link");
                                    dohvatiJson();
                                })
                                pagination.appendChild(link);
                            }
                        }else{
                            for(let i = page-3;  i<=res['rows'] ;i++){

                                let link = document.createElement("p")
                                link.setAttribute("data-link", i )
                                link.innerHTML=i;
                                if(page == i){
                                    link.classList.add("active");
                                }
                                link.addEventListener("click", function(){
               
                                    page=this.getAttribute("data-link");
                                    dohvatiJson();
                                })
                                pagination.appendChild(link);
                            }
                        }
                       

                        wrapper.insertAdjacentElement("beforeend", pagination);
                    }
                    else{
                        if(document.querySelector("#pagination")){
                            (document.querySelector("#pagination").remove())
                        }
                    }
                }else{
                    card_holder.innerHTML='Nismom ništa pronasli po tim kriterijumima'
                }

            
            }
            catch(e){

            }
        }
    }
    xhr.send();


}

window.addEventListener("load", dohvatiJson)