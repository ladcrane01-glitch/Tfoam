let cart = [];
let total = 0;

function addItem(name, selectId) {
  const select = document.getElementById(selectId);
  const price = parseInt(select.value);
  const text = select.options[select.selectedIndex].text;

  cart.push(text);
  total += price;

  document.getElementById("cart").innerHTML += `<li>${text}</li>`;
  document.getElementById("total").innerText = total;

  document.getElementById("orderDetails").value = cart.join(", ");
  document.getElementById("totalAmount").value = total;
}
