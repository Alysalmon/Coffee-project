<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coffee & Pastry Menu</title>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to right, #ff9966, #ff5e62);
            color: #fff;
            text-align: center;
            padding: 20px;
        }

        header {
            font-size: 28px;
            font-weight: bold;
            text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.3);
            animation: fadeIn 1.5s ease-in-out;
            margin-bottom: 20px;
        }

        .container {
            margin-bottom: 20px;
        }

        /* Select Dropdown Styling */
        select {
            padding: 10px;
            border-radius: 5px;
            border: none;
            outline: none;
            background: #fff;
            font-size: 16px;
            font-weight: bold;
            color: #333;
            cursor: pointer;
            transition: box-shadow 0.3s ease;
            margin-bottom: 20px;
        }

        select:hover {
            box-shadow: 0px 3px 10px rgba(255, 255, 255, 0.5);
        }

        /* Card Layout */
        .product-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
        }

        .product-card {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            overflow: hidden;
            width: 250px;
            padding: 15px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.3);
            transition: transform 0.3s ease;
            text-align: center;
        }

        .product-card:hover {
            transform: scale(1.05);
        }

        .product-img {
            width: 100%;
            height: 150px;
            border-radius: 10px;
            object-fit: cover;
            box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.2);
        }

        .product-name {
            font-size: 20px;
            font-weight: bold;
            margin: 10px 0;
        }

        .product-category {
            font-size: 14px;
            font-style: italic;
        }

        .product-description {
            font-size: 14px;
            margin: 10px 0;
        }

        .product-amount {
            font-size: 18px;
            font-weight: bold;
            color: #ffdd57;
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

    <header>Coffee & Pastry Menu</header>

    <div class="container">
        <label for="categoryFilter">Filter by Category: </label>
        <select id="categoryFilter" onchange="filterProducts()">
            <option value="all">All</option>
            <option value="Hot">Hot</option>
            <option value="Cold">Cold</option>
            <option value="Frappe">Frappe</option>
            <option value="Pastry">Pastry</option>
        </select>
    </div>

    <div id="productContainer" class="product-container"></div>

    <script>
        const xhttp = new XMLHttpRequest();
        
        xhttp.onreadystatechange = function () {
            if (xhttp.readyState == 4 && xhttp.status == 200) {
                const xmlDoc = xhttp.responseXML;
                const products = xmlDoc.getElementsByTagName("product");
                const container = document.getElementById("productContainer");

                // Load all products initially
                for (let i = 0; i < products.length; i++) {
                    const card = document.createElement("div");
                    card.classList.add("product-card");
                    card.innerHTML = `
                        <img class="product-img" src="${products[i].getElementsByTagName("img")[0].childNodes[0].nodeValue}" alt="${products[i].getElementsByTagName("name")[0].childNodes[0].nodeValue}">
                        <div class="product-name">${products[i].getElementsByTagName("name")[0].childNodes[0].nodeValue}</div>
                        <div class="product-category">${products[i].getElementsByTagName("category")[0].childNodes[0].nodeValue}</div>
                        <div class="product-description">${products[i].getElementsByTagName("description")[0].childNodes[0].nodeValue}</div>
                        <div class="product-amount">${products[i].getElementsByTagName("amount")[0].childNodes[0].nodeValue}</div>
                    `;
                    container.appendChild(card);
                }
            }
        };

        xhttp.open("GET", "coffee.xml", true);
        xhttp.send();

        function filterProducts() {
            const xmlDoc = xhttp.responseXML;
            const container = document.getElementById("productContainer");
            const products = xmlDoc.getElementsByTagName("product");
            const selectedCategory = document.getElementById("categoryFilter").value;

            container.innerHTML = ""; // Clear existing product cards

            for (let i = 0; i < products.length; i++) {
                const img = products[i].getElementsByTagName("img")[0].childNodes[0].nodeValue;
                const name = products[i].getElementsByTagName("name")[0].childNodes[0].nodeValue;
                const category = products[i].getElementsByTagName("category")[0].childNodes[0].nodeValue;
                const description = products[i].getElementsByTagName("description")[0].childNodes[0].nodeValue;
                const amount = products[i].getElementsByTagName("amount")[0].childNodes[0].nodeValue;

                if (selectedCategory === "all" || category === selectedCategory) {
                    const card = document.createElement("div");
                    card.classList.add("product-card");
                    card.innerHTML = `
                        <img class="product-img" src="${img}" alt="${name}">
                        <div class="product-name">${name}</div>
                        <div class="product-category">${category}</div>
                        <div class="product-description">${description}</div>
                        <div class="product-amount">${amount}</div>
                    `;
                    container.appendChild(card);
                }
            }
        }
    </script>
</body>
</html>
