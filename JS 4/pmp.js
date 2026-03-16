const unitPrice=1000;
const quantityInput = document.getElementById("quantity");
const totalPriceDisplay = document.getElementById("totalPrice");
quantityInput.addEventListener("input", function(){
    let quantity = parseInt(quantityInput.value);
    if (quantity<0){
        alert("Error");
        quantity=0;
        quantityInput.value=0;

    }
    let total=unitPrice*quantity;
    totalPriceDisplay.textContent=total;
    if(total>1000){
        alert("Congratutaltions ! you are eligible for gift coupon");
    }
});