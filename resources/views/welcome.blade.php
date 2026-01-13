<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restoran Acy</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #ffe6f2;
            color: #333;
            font-family: 'Poppins', sans-serif;
        }

        .header {
            background: linear-gradient(135deg, #ff99cc, #ff66b3);
            padding: 70px 20px 40px;
            text-align: center;
            color: white;
            border-bottom-left-radius: 40px;
            border-bottom-right-radius: 40px;
        }

        .header h1 {
            font-size: 3rem;
            font-weight: 700;
        }

        .header p {
            font-size: 1.2rem;
            opacity: 0.9;
        }

        .header-img {
            width: 75%;
            max-width: 600px;
            border-radius: 25px;
            margin-top: 20px;
            box-shadow: 0 6px 25px rgba(255, 51, 153, 0.4);
            border: 4px solid white;
        }

        .btn-pink {
            background-color: #ff4da6;
            border: none;
            padding: 12px 30px;
            border-radius: 30px;
            color: white;
            font-size: 1.1rem;
            transition: 0.3s;
            margin-top: 20px;
        }

        .btn-pink:hover {
            background-color: #e60073;
            transform: scale(1.05);
        }

        .section-title {
            font-weight: 700;
            font-size: 2rem;
            text-align: center;
            margin-top: 40px;
            margin-bottom: 30px;
            color: #cc0066;
        }

        .menu-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 4px 15px rgba(255, 102, 178, 0.2);
            padding: 20px;
            transition: 0.3s;
        }
        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 20px rgba(255, 102, 178, 0.3);
        }

        .menu-card img {
            border-radius: 15px;
            height: 180px;
            object-fit: cover;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

    <!-- HEADER -->
    <div class="header">
        <h1>Selamat Datang di Restoran Acy</h1>
        <p>Hidangan lezat dengan sentuhan manis dan penuh cinta 💗</p>

        <!-- 🌸 Gambar Makanan Utama -->
        <img src="https://images.unsplash.com/photo-1553621042-f6e147245754" 
             class="header-img"
             alt="Makanan Lezat Restoran Acy">
        
        <br>

        <a href="/menus" class="btn btn-pink mt-3">Lihat Menu</a>
    </div>

    <!-- MENU FAVORIT -->
    <div class="container">
        <h2 class="section-title">Menu Favorit</h2>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="menu-card">
                    <img src="https://images.unsplash.com/photo-1565299507177-b0ac66763828" alt="">
                    <h5 class="fw-bold">Burger Chessee </h5>
                    <p>Burger dengan isian daging, sayur dan keju yang melimpah  Restoran Acy.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="menu-card">
                    <img src="https://images.unsplash.com/photo-1600891964599-f61ba0e24092" alt="">
                    <h5 class="fw-bold">Mix Platter</h5>
                    <p>Berbagai macam makanan khas Retoran Acy.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="menu-card">
                    <img src="" alt="">
                    <h5 class="fw-bold">Steak</h5>
                    <p>Pedas nikmat dengan saus manis ala Acy.</p>
                </div>
            </div>
        </div>

        <div class="text-center mt-4">
            <a href="/menus" class="btn btn-pink">Lihat Semua Menu</a>
        </div>
    </div>

</body>
</html>
