<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Jewellery Categories</title>

<style>
/* ===== CATEGORY SECTION ===== */
.category-section{
    padding:40px;
    background:#f8f9fa;
}

.category-row{
    display:grid;
    grid-template-columns: repeat(3, 1fr);
    gap:25px;
}

/* ===== CARD ===== */
.category-card{
    background:#fff;
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 6px 15px rgba(0,0,0,0.15);
    text-align:center;
    position:relative;
    height:380px;          /* SAME HEIGHT */
}

/* ===== IMAGE ===== */
.category-card img{
    width:100%;
    height:230px;          /* SAME IMAGE SIZE */
    object-fit:cover;
}

/* ===== BUTTON CONTAINER ===== */
.category-content{
    position:absolute;
    bottom:0;
    width:100%;
    padding:20px;
    background:#d8a635;
    display:flex;
    justify-content:center;
}

/* ===== BUTTON ===== */
.category-content a{
    background:#7fb800;
    color:#fff;
    text-decoration:none;
    padding:12px 30px;
    border-radius:8px;
    font-size:18px;
    font-weight:bold;
    transition:0.3s;
}

.category-content a:hover{
    background:#5f8f00;
}

/* ===== RESPONSIVE ===== */
@media(max-width:900px){
    .category-row{
        grid-template-columns:1fr 1fr;
    }
}

@media(max-width:600px){
    .category-row{
        grid-template-columns:1fr;
    }
}
</style>
</head>

<body>

<div class="category-section">
    <div class="category-row">

        <!-- Necklace -->
        <div class="category-card">
            <img src="images/necklace.jpg" alt="Necklace">
            <div class="category-content">
                <a href="#">Necklace</a>
            </div>
        </div>

        <!-- Rings -->
        <div class="category-card">
            <img src="images/ring.jpg" alt="Rings">
            <div class="category-content">
                <a href="#">Rings</a>
            </div>
        </div>

        <!-- Earrings -->
        <div class="category-card">
            <img src="images/earring.jpg" alt="Earrings">
            <div class="category-content">
                <a href="#">Earrings</a>
            </div>
        </div>

    </div>
</div>

</body>
</html>
