// 'use strict';

function copyOwnershipCode() {
  const ownershipCodeElement = document.getElementById('ownershipCode');
  const codeToCopy = ownershipCodeElement.innerText.trim();

  const textarea = document.createElement('textarea');
  textarea.value = codeToCopy;
  document.body.appendChild(textarea);
  textarea.select();
  document.execCommand('copy');
  document.body.removeChild(textarea);

  // You can also provide user feedback, like changing the button text
  // or showing a tooltip to indicate that the code has been copied.
  return false;
}

var pricewitharticlesinput = document.getElementById('price_with_articles');
var pricewithoutarticlesinput = document.getElementById('price_without_articles');
var newpriceinputwith = document.getElementById('new_price_with_articles');
var newpriceinputwithout = document.getElementById('new_price_without_articles');

showpercentage(pricewitharticlesinput, "show_percentage_with_articles", newpriceinputwith);
showpercentage(pricewithoutarticlesinput, "show_percentage_without_articles", newpriceinputwithout);

function showpercentage(elem, show_percentage_with_articles, newpriceinput) {
  if(elem.value > 0){
    console.log(elem.value)
    if (isNaN(elem.value)) {
      document.getElementById(show_percentage_with_articles).innerHTML = "";
    } else  {
    var admin_percentage = parseFloat(document.getElementById('admin_percentage').value);
    var newpricewitharticles = parseFloat(elem.value) + (parseFloat(elem.value) * admin_percentage) / 100;
    document.getElementById(show_percentage_with_articles).innerHTML = "The Price with admin commission is : " + newpricewitharticles;
    newpriceinput.value = newpricewitharticles.toString();
  }}else{
    elem.addEventListener('input', function () {
      var pricewitharticles = parseFloat(this.value);
      console.log(pricewitharticles)
      if (isNaN(pricewitharticles)) {
        document.getElementById(show_percentage_with_articles).innerHTML = "";
      } else  {
        var admin_percentage = parseFloat(document.getElementById('admin_percentage').value);
        var newpricewitharticles = pricewitharticles + (pricewitharticles * admin_percentage) / 100;
        document.getElementById(show_percentage_with_articles).innerHTML = "The Price with admin commission is : " + newpricewitharticles;
        newpriceinput.value = newpricewitharticles.toString();
      }
    });
  }

}



