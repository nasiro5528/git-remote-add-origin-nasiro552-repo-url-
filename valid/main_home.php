<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hermata Kebele Platform</title>

    <head>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/typed.js/2.0.12/typed.min.js"></script>
    </head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">


    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #e74c3c;
            --accent-color: rgb(18, 243, 138);
            --light-color: #ecf0f1;
            --dark-color: #2c3e50;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            color: #333;

        }

        .header {
            background-color: rgba(0, 9, 12, 0.88);

            box-shadow: 0 2px 10px rgba(22, 22, 22, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;

        }

        .logo {
            height: 60px;
            transition: all 0.3s;
        }

        .logo:hover {
            transform: scale(1.05);
        }

        .main-nav-link {
            color: white;
            font-weight: 700;
            padding: 10px 15px;
            border-radius: 5px;
            transition: all 0.3s;
            text-decoration: none;
        }

        .main-nav-link:hover {
            color: var(--secondary-color);
            background-color: rgba(231, 76, 60, 0.1);
        }

        .section-hero {
            padding: 80px 0;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.9) 0%, rgba(205, 238, 247, 0.9) 100%);
        }

        .heading-primary {
            font-size: 3.5rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 20px;
            line-height: 1.2;

        }

        .palt {
            color: var(--secondary-color);
            position: relative;
            display: inline-block;
        }

        .palt::after {
            content: '';
            position: absolute;
            bottom: 5px;
            left: 0;
            width: 100%;
            height: 8px;
            background-color: rgba(243, 156, 18, 0.4);
            z-index: -1;
        }

        .hero-description {
            font-size: 1.1rem;
            line-height: 1.7;
            color: #555;
            margin-bottom: 30px;
        }

        .btn {
            padding: 12px 25px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 0.9rem;
        }

        .btn--full {
            background-color: var(--secondary-color);
            color: white;
            border: 2px solid var(--secondary-color);
        }

        .btn--full:hover {
            background-color: #c0392b;
            border-color: #c0392b;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(231, 76, 60, 0.3);
        }

        .btn--outfline-1 {
            background-color: transparent;
            color: var(--secondary-color);
            border: 2px solid var(--secondary-color);
        }

        .btn--outfline-1:hover {
            background-color: var(--secondary-color);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(231, 76, 60, 0.3);
        }

        .hero-img {
            border-radius: 10px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            transition: all 0.5s;
            max-width: 100%;
            height: auto;
        }

        .hero-img:hover {
            transform: scale(1.02);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
        }

        .deliver-imgs {
            display: flex;
            align-items: center;
            margin-top: 30px;
        }

        .deliver-imgs img {
            height: 50px;
            width: 50px;
            border-radius: 50%;
            border: 3px solid white;
            margin-right: -15px;
            transition: all 0.3s;
        }

        .deliver-imgs img:hover {
            transform: scale(1.2);
            z-index: 1;
        }

        .deliver-text {
            margin-top: 20px;
            font-size: 1.1rem;
            color: #555;
        }

        .text {
            font-weight: 700;
            color: var(--secondary-color);

        }

        /* Animation */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .hero-text-box {
            animation: fadeInUp 1s ease-out;
        }

        .hero-imag-box {
            animation: fadeInUp 1s ease-out 0.3s;
            animation-fill-mode: both;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .heading-primary {
                font-size: 2.5rem;
            }

            .hero-text-box,
            .hero-imag-box {
                text-align: center;
            }

            .deliver-imgs {
                justify-content: center;
            }

            .typed-cursor {
                color: var(--secondary-color);
                font-weight: 700;
            }

            .icon-hover:hover {
                transform: scale(1.1);
                transition: transform 0.3s ease;

            }

            .main-nav-list list-unstyled d-flex mb-0 {
                color: white;
            }

            .py-3 {
                height: 1px;
            }


        }

        .dropdown {
            position: relative;
            display: inline-block;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            background-color: #fff;
            border-radius: 10px;
            list-style: none;
            padding: 5px 0;
            margin: 0;
            border: 1px solid #ccc;
            min-width: 150px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .dropdown-content a {
            display: block;
            padding: 8px 16px;
            color: #333;
            text-decoration: none;
        }

        .dropdown-content a:hover {
            background-color: #f0f0f0;

        }
    </style>
</head>

<body>
    <header class="header py-3">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <img class="logo" src="./image/ethiopian.png" alt="logo image">
                <nav class="main-nav d-none d-lg-block">
                    <ul class="main-nav-list list-unstyled d-flex mb-0">
                        <li class="mx-2"><a class="main-nav-link" href="#">Home</a></li>
                        <li class="mx-2"><a class="main-nav-link" href="#">Service</a></li>
                        <li class="mx-2"><a class="main-nav-link" href="#">contact</a></li>



                        <ul>
                            <li class="dropdown">
                                <strong> <a href="#" style="text-decoration: none; color:white; padding: 8px 12px; margin-top: 100px;">About ▾</a></strong>
                                <ul class="dropdown-content">
                                    <li> <i><a href="Culture.php">Culture</a></i></li>
                                    <li><a href="Office.php">Offices</a></li>
                                    <li><a href="location.php">Locations</a></li>
                                    <li><a href="History.php">History</a></li>
                                    <li><a href="History.php">Relligous</a></li>
                                </ul>
                            </li>
                        </ul>

                        <script>
                            const dropdown = document.querySelector('.dropdown');
                            const dropdownContent = document.querySelector('.dropdown-content');

                            dropdown.addEventListener('click', (e) => {
                                e.preventDefault();
                                dropdownContent.style.display = dropdownContent.style.display === 'block' ? 'none' : 'block';
                            });

                            window.addEventListener('click', (e) => {
                                if (!dropdown.contains(e.target)) {
                                    dropdownContent.style.display = 'none';
                                }
                            });
                        </script>
                    </ul>
                </nav>
                <button class="btn btn-outline-secondary d-lg-none">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </header>

    <main>
        <section class="section-hero">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="hero-text-box">

                            <h1 class="heading-primary">Hermata kebele </h1>
                            <h3><span class="text" id="typed-text">Welcome Come to Hermeta Kebele.</span></h3>
                            <p class="hero-description"> Hermata is found in Jimma town. The whole areas in Hirmata consist of 11800 peoples,
                                from which 5800 are males and 6000 are females. The number of houses reaches about
                                216; as researches show in 2016 E.C. the prominent feature of the community can be stated
                                as follows.</p>
                            <div class="d-flex flex-wrap gap-3">
                                <a href="#" class="btn btn--full">Visit</a>
                                <a href="index.php" class="btn btn--outfline-1">Login <i class="fas fa-arrow-down ms-2"></i></a>
                            </div>
                            <div class="deliver-meals">
                                <div class="deliver-imgs">
                                    <img src="./customer-img/customers-0.jpg" alt="customer photo">
                                    <img src="./customer-img/customer-3.jpg" alt="customer photo">
                                    <img src="./customer-img/customer-6.jpg" alt="customer photo">
                                    <img src="./customer-img/customer-4.jpg" alt="customer photo">
                                    <img src="./customer-img/customer-5.jpg" alt="customer photo">
                                    <img src="./customer-img/customer-6.jpg" alt="customer photo">
                                </div>
                                <p class="deliver-text"><span class="text">9000+</span> registered last year</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="hero-imag-box text-center">
                            <img src="./image/jimma coffe.webp" class="hero-img img-fluid" alt="picture of hermata kebele">
                        </div>
                    </div>
                </div>
            </div>
            <!-- Bootstrap JS Bundle with Popper -->
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

            <!-- Social Media Icons at Bottom -->


        </section>

    </main>
    <script src="main.js"></script>
    <footer class="bg-dark text-white text-center py-3 mt-auto">
        <div style=" display:flex; justify-content:space-between;">
            <div>
                <a style="height:2px;;" href="#" class="text-decoration-none mx-3 icon-hover">
                    <i class="bi bi-facebook fs-3 text-primary"></i>
                </a>
                <a href="#" class="text-decoration-none mx-3 icon-hover">
                    <i class="bi bi-telegram fs-3 text-info"></i>
                </a>
                <a href="#" class="text-decoration-none mx-3 icon-hover">
                    <i class="bi bi-whatsapp fs-3 text-success"></i>
                </a>
                <a href="#" class="text-decoration-none mx-3 icon-hover">
                    <i class="bi bi-instagram fs-3 text-danger"></i>
                </a>
                <a href="#" class="text-decoration-none mx-3 icon-hover">
                    <i class="bi bi-envelope fs-3 text-secondary"></i>
                </a>

            </div>

        </div>
        <p class="m-0">&copy; <?php echo date("Y"); ?> hermeta kebele. All rights reserved.</p>
    </footer>

</body>

</html>