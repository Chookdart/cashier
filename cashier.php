<?php
require "db.php";
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Cashier</title>
    <script src="https://unpkg.com/html5-qrcode"></script>
     <link rel="stylesheet" href="css/cashier.css" />
</head>

<body>
     

<h2 style="text-align:center;">CASHIER - SIS</h2>

<div id="reader"></div>

<button id="ScanBtn" onclick="startScanner()">Scan</button>
<button id="ScanBtn" onclick="stopScanner()">Stop Scan</button>

<div class="input-box">
                <input type="text" class="input-field" id="manual_code" placeholder="Enter Product Code" required>
               
                <label for="log-email" class="label"></label>
                 <button class="btn-add" onclick="manualAdd()">Add</button>
            </div>





<h3>Items Scanned:</h3>
<table id="cartTable">
    <tr>
        <th>Product</th>
        <th>Price</th>
        <th>Qty</th>
        <th>Subtotal</th>
        <th>Actions</th>
    </tr>
    
</table>

<button onclick="checkout()">Checkout</button>

<script>
let scanner;
let cart = [];


function startScanner() {
    scanner = new Html5Qrcode("reader");

    scanner.start(
        { facingMode: "environment" },
        {
            fps: 10,
            qrbox: 250
        },
        qrCodeMessage => {
            fetchProduct(qrCodeMessage);
        }
    );
}

function stopScanner() {
    if (scanner) scanner.stop();
}

function fetchProduct(productID) {
    fetch("fetch_product.php?id=" + productID)
        .then(res => res.json())
        .then(product => {
            if (!product) return alert("Invalid QR!");

            addToCart(product);
        });
}


function manualAdd() {
    let code = document.getElementById("manual_code").value.trim();
    if (code === "") return alert("Enter a code first.");
    fetchProduct(code);

}

function addToCart(product) {
    let existing = cart.find(item => item.ID == product.ProductID);

    if (existing) {
        existing.qty++;
        existing.subtotal = existing.qty * existing.price;
    } else {
        cart.push({
            ID: product.ProductID,
            name: product.ProductName,
            price: product.Price,
            qty: 1,
            subtotal: product.Price
        });
    }
    updateTable();
}

function updateTable() {
    let table = document.getElementById("cartTable");
    table.innerHTML = `
        <tr>
            <th>Product</th>
            <th>Price</th>
            <th>Qty</th>
            <th>Subtotal</th>
            <th>Actions</th>
        </tr>
    `;

    cart.forEach((item, index) => {
        table.innerHTML += `
            <tr>
                <td>${item.name}</td>
                <td>${item.price}</td>
                <td>${item.qty}</td>
                <td>${item.subtotal}</td>
                <td>
                    <button onclick="increaseQty(${index})">+</button>
                    <button onclick="decreaseQty(${index})">-</button>\
                    <button onclick="deleteItem(${index})" style="color:red;">Delete</button>
                </td>
            </tr>
        `;
    });
}

function increaseQty(index) {
    cart[index].qty++;
    cart[index].subtotal = cart[index].qty * cart[index].price;
    updateTable();
}

function decreaseQty(index) {
    if (cart[index].qty > 1) {
        cart[index].qty--;
        cart[index].subtotal = cart[index].qty * cart[index].price;
    } else{
        cart.splice(index, 1);
    }
    updateTable();
}

function deleteItem(index) {
    cart.splice(index, 1);
    updateTable(); 
}

function checkout() {
    fetch("checkout.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(cart)
    })
    .then(res => res.text())
    .then(msg => {
        alert(msg);
        cart = [];
        updateTable();
    });
}
</script>

</body>
</html>
