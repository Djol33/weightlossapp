let plus = document.querySelector("#plus");
plus.addEventListener("click", function(){
    dodajElemente()
})

function dodajElemente(){
    let wrap = document.querySelector("#ingredients-container")
    let plus = document.querySelector("#plus");
    let plus_parent = plus.parentElement;
    let x = document.createElement("p")
    x.innerHTML="x";
    x.addEventListener("click", function(){
        x.parentElement.remove();
    })
    plus_parent.appendChild(x);
    plus.remove();

    let ingredientGroup = document.createElement('div');
    ingredientGroup.classList.add('ingredient-group');

    let ingredientInput = document.createElement('input');
    ingredientInput.type = 'text';
    ingredientInput.name = 'ingredients[]';
    ingredientInput.setAttribute("list","listahrane");
    ingredientInput.placeholder = 'Namirnica';
    ingredientInput.required = true;

    let quantityInput = document.createElement('input');
    quantityInput.type = 'number';
    quantityInput.name = 'quantities[]';
    quantityInput.placeholder = 'Količina';
    quantityInput.required = true;

    let plusSpan = document.createElement('span');
    plusSpan.id = 'plus';
    plusSpan.textContent = '+';



    ingredientGroup.appendChild(ingredientInput);
    ingredientGroup.appendChild(quantityInput);
    ingredientGroup.appendChild(plusSpan);

    wrap.appendChild(ingredientGroup);
    plus = document.querySelector("#plus");
  plus.addEventListener("click", dodajElemente)
}
