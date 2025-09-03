
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <!DOCTYPE html>
<html lang="en" class="no-js" >
<head>

    <!--- basic page needs
    ================================================== -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Grace</title>

    <script>
        document.documentElement.classList.remove('no-js');
        document.documentElement.classList.add('js');
    </script>

    <!-- CSS
    ================================================== -->
    <link rel="stylesheet" href="../../../mg/css/vendor.css">
    <link rel="stylesheet" href="../../../mg/css/styles.css">

    <!-- favicons
    ================================================== -->
    <link rel="apple-touch-icon" sizes="180x180" href="apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="favicon-16x16.png">
    <link rel="manifest" href="site.webmanifest">

</head>


<body id="top">
    
    <!-- preloader
    ================================================== -->
    <div id="preloader">
        <div id="loader" class="dots-fade">
            <div></div>
            <div></div>
            <div></div>
        </div>
    </div>

    <!-- page wrap
    ================================================== -->
    <div id="page" class="s-pagewrap ss-home">


        <!-- # site header 
        ================================================== -->
        <header class="s-header">

            <div class="container s-header__content">
                
                <div class="s-header__block">
                    
                    <a class="header-menu-toggle" href="#0"><span>Menu</span></a>
                </div> <!-- end s-header__block -->
            
                <nav class="header-nav">    
                    <ul class="header-nav__links">
                        <li class="current"><a class="smoothscroll" href="#intro">Intro</a></li>
                        <li><a class="smoothscroll" href="#about">About</a></li>
                        <li><a class="smoothscroll" href="#menu">Menu</a></li>
                        <li><a class="smoothscroll" href="#gallery">Gallery</a></li>

                        <li>
                            <a href = "" onclick = "event.preventDefault(); getElementById('logout-form').submit();">
                                Logout
                            </a>
                           
                            <form id= "logout-form" method ="POST" action= "{{ route('logout') }}">
                                @csrf
                            </form>
                        </li>
                       
                    </ul> <!-- end header-nav__links -->  
                    
                    <div class="header-contact">
                        <a href="tel:+" class="header-contact__num btn">
                            <svg id="Layer_1" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-width="1.5" width="24" height="24" color="#000000"><defs><style>.cls-6376396cc3a86d32eae6f0dc-1{fill:none;stroke:currentColor;stroke-miterlimit:10;}</style></defs><path class="cls-6376396cc3a86d32eae6f0dc-1" d="M19.64,21.25c-2.54,2.55-8.38.83-13-3.84S.2,6.9,2.75,4.36L5.53,1.57,10.9,6.94l-2,2A2.18,2.18,0,0,0,8.9,12L12,15.1a2.18,2.18,0,0,0,3.07,0l2-2,5.37,5.37Z"></path></svg>
                            09257242165
                        </a>
                    </div> <!-- end header-contact -->
                </nav> <!-- end header-nav -->         
            
            </div> <!-- end s-header__content -->

        </header> <!-- end s-header -->


        <!-- # intro
        ================================================== -->
        <section id="intro" class="container s-intro target-section">

            <div class="grid-block s-intro__content">

                <div class="intro-header">
                    <div class="intro-header__overline">Welcome to</div>
                    <h1 class="intro-header__big-type">
                        Graceful<br>
                        Delights
                    </h1>
                </div> <!-- end intro-header -->
                    
                <div class="intro-block-content">

                    <figure class="intro-block-content__pic">
                        <img src="../../../mg/images/food.jpg" alt=""> 
                    </figure> <!-- end intro-pic-secondary -->   

                    <div class="intro-block-content__text-wrap">
                        <p class="intro-block-content__text">
                            “Celebrating Filipino flavors, one bite at a time.”


                        
                        <ul class="intro-block-content__social">
                            <li><a href="#0">FB</a></li>
                            <li><a href="#0">IG</a></li>
                            <li><a href="#0">PI</a></li>
                            <li><a href="#0">X</a></li>
                        </ul>
                    </div> <!-- end intro-block-content__social -->   

                </div> <!-- end intro-block-content -->

                <div class="intro-scroll">
                    <a class="smoothscroll" href="#about">                            
                        <span class="intro-scroll__circle-text"></span>
                        <span class="intro-scroll__text u-screen-reader-text">Scroll Down</span>
                        <div class="intro-scroll__icon">
                            <svg clip-rule="evenodd" fill-rule="evenodd" stroke-linejoin="round" stroke-miterlimit="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="m5.214 14.522s4.505 4.502 6.259 6.255c.146.147.338.22.53.22s.384-.073.53-.22c1.754-1.752 6.249-6.244 6.249-6.244.144-.144.216-.334.217-.523 0-.193-.074-.386-.221-.534-.293-.293-.766-.294-1.057-.004l-4.968 4.968v-14.692c0-.414-.336-.75-.75-.75s-.75.336-.75.75v14.692l-4.979-4.978c-.289-.289-.761-.287-1.054.006-.148.148-.222.341-.221.534 0 .189.071.377.215.52z" fill-rule="nonzero"/></svg>
                        </div>
                    </a>
                </div> <!-- end intro-scroll -->

            </div> <!-- grid-block -->            

        </section> <!-- end s-intro -->


        <!-- # about
        ================================================== -->
        <section id="about" class="container s-about target-section">

            <div class="row s-about__content">

                <div class="column xl-4 lg-5 md-12 s-about__content-start">

                    <div class="section-header" data-num="01">
                        <h2 class="text-display-title">Our Story</h2>
                    </div>  

                    <figure class="about-pic-primary">
                        <img src="../../../mg/images/gallery/fil.jpg" 
                             srcset="../../../mg/images/gallery/fil.jpg 1x, 
                             ../../../mg/images/gallery/fil.jpg 2x" alt=""> 
                    </figure>

                </div> <!-- end s-about__content-start -->

                <div class="column xl-6 lg-6 md-12 s-about__content-end">                   
                    <p>
                   “Kain na!” - a Tagalog phrase that translates as “Let's eat!” - is a kind gesture typically heard by every Filipino. Whether they're having a meal with friends, family, or a random passer-by asking for directions, it's a generous offer to share a humble meal. 
                    </p>

                    <p>
                    Situated in southeast Asia between the Pacific Ocean and the South China Sea, the Philippines consists of over 7,000 islands, the three main islands being Luzon, Visayas, and Mindanao. 
                    </p>

                    <p>
                    Filipino cuisine is not only rich in terms of its bold flavors but also in history and culture that have evolved down the centuries - from its Austronesian origins to today's mixed cuisine of Malay, Spanish, Chinese, and American influences.
                    </p>

                    <p>
                   Many might think that because of these influences, Filipinos lack a distinct cuisine that they can call their own, but the uniqueness of Philippine cuisine comes from its inclusion of ingredients from all over the globe. Rather than being fully influenced by other countries, these foreign influences have been “Filipinized”, creating a unique culinary culture and the baseline of Philippine flavors.
                    </p>

                  
                </div> <!--end column -->
                
            </div> <!-- end s-about__content-end -->
            
        </section> <!-- end s-about -->   


        <!-- # menu
        ================================================== -->
        <section id="menu" class="container s-menu target-section">

            <div class="row s-menu__content">
                
                <div class="column xl-4 lg-5 md-12 s-menu__content-start">

                    <div class="section-header" data-num="02">
                        <h2 class="text-display-title">Our Menu</h2>
                    </div>  

                    <nav class="tab-nav">
                        <ul class="tab-nav__list"> 
                            <li>
                                <a href="tab-signature-blends">
                                    <span>Street food favorites <br> --great for quick bites, sharing platters, or combo boxes.</span>
                                    <svg clip-rule="evenodd" fill-rule="evenodd" stroke-linejoin="round" stroke-miterlimit="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="m14.523 18.787s4.501-4.505 6.255-6.26c.146-.146.219-.338.219-.53s-.073-.383-.219-.53c-1.753-1.754-6.255-6.258-6.255-6.258-.144-.145-.334-.217-.524-.217-.193 0-.385.074-.532.221-.293.292-.295.766-.004 1.056l4.978 4.978h-14.692c-.414 0-.75.336-.75.75s.336.75.75.75h14.692l-4.979 4.979c-.289.289-.286.762.006 1.054.148.148.341.222.533.222.19 0 .378-.072.522-.215z" fill-rule="nonzero"/></svg>
                                </a>
                            </li>
                            <li>
                                <a href="#tab-pastries">
                                    <span>Rice-based native sweets <br> --perfect for pasalubong, meriendas, or dessert trays.</span>
                                    <svg clip-rule="evenodd" fill-rule="evenodd" stroke-linejoin="round" stroke-miterlimit="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="m14.523 18.787s4.501-4.505 6.255-6.26c.146-.146.219-.338.219-.53s-.073-.383-.219-.53c-1.753-1.754-6.255-6.258-6.255-6.258-.144-.145-.334-.217-.524-.217-.193 0-.385.074-.532.221-.293.292-.295.766-.004 1.056l4.978 4.978h-14.692c-.414 0-.75.336-.75.75s.336.75.75.75h14.692l-4.979 4.979c-.289.289-.286.762.006 1.054.148.148.341.222.533.222.19 0 .378-.072.522-.215z" fill-rule="nonzero"/></svg>
                                </a>
                            </li>
                            <li>
                                <a href="#tab-gourmet-treats">
                                    <span>Dashboard-style savory dishes <br> --best for lunch boxes, dine-in, or ready-to-heat meals.</span>
                                    <svg clip-rule="evenodd" fill-rule="evenodd" stroke-linejoin="round" stroke-miterlimit="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="m14.523 18.787s4.501-4.505 6.255-6.26c.146-.146.219-.338.219-.53s-.073-.383-.219-.53c-1.753-1.754-6.255-6.258-6.255-6.258-.144-.145-.334-.217-.524-.217-.193 0-.385.074-.532.221-.293.292-.295.766-.004 1.056l4.978 4.978h-14.692c-.414 0-.75.336-.75.75s.336.75.75.75h14.692l-4.979 4.979c-.289.289-.286.762.006 1.054.148.148.341.222.533.222.19 0 .378-.072.522-.215z" fill-rule="nonzero"/></svg>
                                </a>
                            </li>

                             <li>
                                <a href="#tab-delicacies">
                                    <span>Pinoy Delicacies <br> --perfect sweet ending to any Filipino meal.</span>
                                    <svg clip-rule="evenodd" fill-rule="evenodd" stroke-linejoin="round" stroke-miterlimit="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="m14.523 18.787s4.501-4.505 6.255-6.26c.146-.146.219-.338.219-.53s-.073-.383-.219-.53c-1.753-1.754-6.255-6.258-6.255-6.258-.144-.145-.334-.217-.524-.217-.193 0-.385.074-.532.221-.293.292-.295.766-.004 1.056l4.978 4.978h-14.692c-.414 0-.75.336-.75.75s.336.75.75.75h14.692l-4.979 4.979c-.289.289-.286.762.006 1.054.148.148.341.222.533.222.19 0 .378-.072.522-.215z" fill-rule="nonzero"/></svg>
                                </a>
                            </li>
                        </ul>
                    </nav> <!-- end tab-nav -->

                </div> <!-- end s-menu__content-start -->

                <div class="column xl-6 lg-6 md-12 s-menu__content-end">

                    <div class="tab-content menu-block">

                        <div id="tab-signature-blends" class="menu-block__group tab-content__item">

                            <h6 class="menu-block__cat-name">
                                street food favorites
                            </h6>

                            <ul class="menu-list">
                                <li class="menu-list__item">
                                    <div class="menu-list__item-desc">                                            
                                        <h4>Banana Cue</h4>
                                        <p>
                                            --made by deep-frying saba bananas (a local cooking banana variety) until golden brown, then coating them in caramelized brown sugar. 
                                        </p>
                                    </div>
                                    <div class="menu-list__item-price">
                                        <span>₱20</span>
                                    </div>
                                </li>
                                <li class="menu-list__item">
                                    <div class="menu-list__item-desc">                                            
                                        <h4>Balot (Balut)</h4>
                                        <p>
                                            --fertilized duck egg (usually 14 to 18 days old) that's boiled and eaten warm, often with salt or vinegar. 
                                        </p>
                                    </div>
                                    <div class="menu-list__item-price">
                                        <span>₱35</span> 
                                    </div>
                                </li>
                                <li class="menu-list__item">
                                    <div class="menu-list__item-desc">                                            
                                        <h4>Taho</h4>
                                        <p>
                                            --warm soft silken tofu topped with sweet arnibal (brown sugar syrup) and sago pearls. Sold in the morning by street vendors calling “Tahoooo!”
                                        </p>
                                    </div>
                                    <div class="menu-list__item-price">
                                        <span>₱30</span> 
                                    </div>
                                </li>
                                <li class="menu-list__item">
                                    <div class="menu-list__item-desc">                                            
                                        <h4>Isaw</h4>
                                        <p>
                                            --grilled chicken or pork intestines marinated and skewered, then char-grilled until smoky and crispy. Often dipped in vinegar or sweet sauce.
                                        </p>
                                    </div>
                                    <div class="menu-list__item-price">
                                        <span>₱20 </span> 
                                    </div>
                                </li>
                                <li class="menu-list__item">
                                    <div class="menu-list__item-desc">                                            
                                        <h4> Kwek-Kwek </h4>
                                        <p>
                                            --boiled quail eggs coated in bright orange batter, deep-fried until crispy, and served with sweet or spicy vinegar sauce.
                                        </p>
                                    </div>
                                    <div class="menu-list__item-price">
                                        <span>₱20</span> 
                                    </div>
                                </li>
                            </ul> <!-- end menu-list -->

                        </div> <!-- end tab-content__item -->


                        <div id="tab-pastries" class="menu-block__group tab-content__item">

                            <h6 class="menu-block__cat-name">
                                rice-based native sweets
                            </h6>

                            <ul class="menu-list">
                                <li class="menu-list__item">
                                    <div class="menu-list__item-desc">                                            
                                        <h4> Bibingka</h4>
                                        <p>
                                        --baked rice cake made with rice flour, coconut milk, and eggs, traditionally cooked in clay pots with hot coals.
                                         Topped with salted egg, cheese, and grated coconut.
                                        </p>
                                    </div>
                                    <div class="menu-list__item-price">
                                        <span>₱</span>15
                                    </div>
                                </li>
                                <li class="menu-list__item">
                                    <div class="menu-list__item-desc">                                            
                                        <h4>Suman</h4>
                                        <p>
                                        --glutinous rice cooked in coconut milk, wrapped in banana leaves, and steamed. Variants include:
                                        Suman sa Lihiya--dipped in sugar or served with latik.
                                        Suman sa Ibus--cylindrical and tightly wrapped in buri leaves.
                                        </p>
                                    </div>
                                    <div class="menu-list__item-price">
                                        <span>₱</span>30
                                    </div>
                                </li>
                                <li class="menu-list__item">
                                    <div class="menu-list__item-desc">                                            
                                        <h4>Maja Blanca</h4>
                                        <p>
                                        --though primarily made from coconut milk and cornstarch, some recipes use rice
                                         flour for a firmer, smoother texture. Usually topped with sweet corn and latik.
                                        </p>
                                    </div>
                                    <div class="menu-list__item-price">
                                        <span>₱</span>25
                                    </div>
                                </li>
                                <li class="menu-list__item">
                                    <div class="menu-list__item-desc">                                            
                                        <h4>Sapin-Sapin</h4>
                                        <p>
                                        -- a colorful, layered rice cake made with glutinous rice flour, coconut milk, and sugar. Each layer
                                         has different flavors like ube (purple yam), langka (jackfruit), and coconut.
                                        </p>
                                    </div>
                                    <div class="menu-list__item-price">
                                        <span>₱</span>35
                                    </div>
                                </li>
                                <li class="menu-list__item">
                                    <div class="menu-list__item-desc">                                            
                                        <h4>Biko</h4>
                                        <p>
                                        --a rich, sticky rice cake made with glutinous rice, brown sugar, and coconut milk, topped with caramelized latik (coconut curds).
                                         Often served in bilao trays during fiestas or holidays.
                                        </p>
                                    </div>
                                    <div class="menu-list__item-price">
                                        <span>₱</span>40
                                    </div>
                                </li>
                            </ul> <!-- end menu-list -->

                        </div> <!-- end tab-content__item -->


                        <div id="tab-gourmet-treats" class="menu-block__group tab-content__item">

                            <h6 class="menu-block__cat-name">
                                Dashboard-style savory dishes
                            </h6>

                            <ul class="menu-list">
                                <li class="menu-list__item">
                                    <div class="menu-list__item-desc">                                            
                                        <h4>Adobo</h4>
                                        <p>
                                        --most iconic Filipino dish, made with pork or chicken simmered in soy sauce, vinegar, garlic, and bay leaves. 
                                        It's savory, tangy, and aromatic — often better the next day!
                                        </p>
                                    </div>
                                    <div class="menu-list__item-price">
                                        <span>₱</span>75
                                    </div>
                                </li>
                                <li class="menu-list__item">
                                    <div class="menu-list__item-desc">                                            
                                        <h4>Sinigang</h4>
                                        <p>
                                        --comforting sour soup made with pork, shrimp, or fish, flavored with tamarind, calamansi, or green mango, 
                                        and loaded with vegetables like kangkong, labanos, and sitaw. Best served hot with rice.
                                        </p>
                                    </div>
                                    <div class="menu-list__item-price">
                                        <span>₱</span>60
                                    </div>
                                </li>
                                <li class="menu-list__item">
                                    <div class="menu-list__item-desc">                                            
                                        <h4>Kare-Kare</h4>
                                        <p>
                                        --a rich and creamy peanut-based stew, usually made with oxtail, tripe, and vegetables like eggplant and 
                                        string beans. It's always served with bagoong (fermented shrimp paste) for that extra umami punch.
                                        </p>
                                    </div>
                                    <div class="menu-list__item-price">
                                        <span>₱</span>55
                                    </div>
                                </li>
                                <li class="menu-list__item">
                                    <div class="menu-list__item-desc">                                            
                                        <h4>Menudo</h4>
                                        <p>
                                        --a hearty tomato-based pork stew with potatoes, carrots, hotdogs, and pork liver. Slightly sweet and savory,
                                         it's a go-to dish for birthdays and fiestas. 
                                        </p>
                                    </div>
                                    <div class="menu-list__item-price">
                                        <span>₱</span>70
                                    </div>
                                </li>
                                <li class="menu-list__item">
                                    <div class="menu-list__item-desc">                                            
                                        <h4>Tinolang Manok</h4>
                                        <p>
                                        --a soothing chicken soup cooked with ginger, green papaya, and chili leaves (dahon ng sili). Light, healthy,
                                         and perfect for rainy days or when you're feeling under the weather.
                                        </p>
                                    </div>
                                    <div class="menu-list__item-price">
                                        <span>₱</span>90
                                    </div>
                                </li>
                            </ul> <!-- end menu-list -->
                            
                        </div> <!-- end tab-content__item -->

                         <div id="#tab-delicacies" class="menu-block__group tab-content__item">

                            <h6 class="menu-block__cat-name">
                                pinoy delicacies
                            </h6>

                            <ul class="menu-list">
                                <li class="menu-list__item">
                                    <div class="menu-list__item-desc">                                            
                                        <h4>Halo-Halo</h4>
                                        <p>
                                            --a popular dessert and snack especially during summer as its main ingredient is 
                                            crushed ice, milk, fruits, beans, nuts, and topped with ice cream.
                                        </p>
                                    </div>
                                    <div class="menu-list__item-price">
                                        <span>₱60</span>
                                    </div>
                                </li>
                                <li class="menu-list__item">
                                    <div class="menu-list__item-desc">                                            
                                        <h4>Leche Flan</h4>
                                        <p>
                                            --filipino's leche flan is distinct for its sweet and rich taste.  The yummy dessert is a combination of milk, sugar, and egg yolks steamed for 30 to
                                             40 minutes or until formed.  It is coated with melted sugar and best served when chilled.
                                        </p>
                                    </div>
                                    <div class="menu-list__item-price">
                                        <span>₱70</span> 
                                    </div>
                                </li>
                                <li class="menu-list__item">
                                    <div class="menu-list__item-desc">                                            
                                        <h4>Turon</h4>
                                        <p>
                                            --a famous Filipino food made of banana wrapped in spring roll wrapper and deep fried until crispy.  It is
                                             then coated with caramelized brown sugar and sometimes sprinkled with sesame seeds. 
                                        </p>
                                    </div>
                                    <div class="menu-list__item-price">
                                        <span>₱15</span> 
                                    </div>
                                </li>
                                <li class="menu-list__item">
                                    <div class="menu-list__item-desc">                                            
                                        <h4>Ube Halaya</h4>
                                        <p>
                                            --it is widely used in the country for cakes, candies, ice cream, and pastries but it is most known in ube halaya, a dessert made by
                                             mashing the boiled ube and then placed in a saucepan along with condensed milk, coconut milk, and butter.
                                        </p>
                                    </div>
                                    <div class="menu-list__item-price">
                                        <span>₱25 </span> 
                                    </div>
                                </li>
                                <li class="menu-list__item">
                                    <div class="menu-list__item-desc">                                            
                                        <h4> Sorbetes </h4>
                                        <p>
                                            --one of the best parts of every children’s party.  This Filipino ice cream is typically made of a combination of coconut milk or powdered milk and cassava flour. 
                                             It comes in several flavors including cheese, chocolate, mango, and ube 
                                        </p>
                                    </div>
                                    <div class="menu-list__item-price">
                                        <span>₱30</span> 
                                    </div>
                                </li>
                            </ul> <!-- end menu-list -->

                        </div> <!-- end tab-content__item -->


                    </div> <!-- menu-block -->

                </div> <!-- end s-menu__content-end -->

            </div> <!-- end s-menu__content -->

        </section> <!-- end s-menu -->  


        <!-- # gallery
        ================================================== -->
        <section id="gallery" class="container s-gallery target-section">

            <div class="row s-gallery__header">
                <div class="column xl-12 section-header-wrap">
                    <div class="section-header" data-num="03">
                        <h2 class="text-display-title">Gallery</h2>
                    </div>               
                </div> <!-- end section-header-wrap -->   
            </div> <!-- end s-gallery__header -->   

            <div class="gallery-items grid-cols grid-cols--wrap">

                <div class="gallery-items__item grid-cols__column">
                    <a href="../../../mg/images/gallery/banana.jpg" class="gallery-items__item-thumb glightbox">
                        <img src="../../../mg/images/gallery/banana.jpg" 
                            srcset="../../../mg/images/gallery/banana.jpg,
                                    ../../../mg/images/gallery/banana.jpg" alt="">                                
                    </a>
                </div> <!-- end gallery-items__item-->
    
                <div class="gallery-items__item grid-cols__column">
                    <a href="../../../mg/images/gallery/balut.jpg" class="gallery-items__item-thumb glightbox">
                        <img src="../../../mg/images/gallery/balut.jpg " 
                             srcset="../../../mg/images/gallery/balut.jpg , 
                                    ../../../mg/images/gallery/balut.jpg " alt="">
                    </a>
                </div> <!-- end gallery-items__item -->
    
                <div class="gallery-items__item grid-cols__column">
                    <a href="../../../mg/images/gallery/Isaw.jpg" class="gallery-items__item-thumb glightbox">
                        <img src="../../../mg/images/gallery/Isaw.jpg" 
                            srcset="../../../mg/images/gallery/Isaw.jpg" alt="">
                    </a>
                </div> <!-- end gallery-items__item -->
    
                <div class="gallery-items__item grid-cols__column">
                    <a href="../../../mg/images/gallery/taho.jpg" class="gallery-items__item-thumb glightbox">
                        <img src="../../../mg/images/gallery/taho.jpg" 
                            srcset="../../../mg/images/gallery/taho.jpg , 
                                    ../../../mg/images/gallery/taho.jpg" alt="">
                    </a>
                </div> <!-- end gallery-items__item -->
    
                <div class="gallery-items__item grid-cols__column">
                    <a href="../../../mg/images/gallery/kwek.jpg" class="gallery-items__item-thumb glightbox">
                        <img src="../../../mg/images/gallery/kwek.jpg" 
                            srcset="../../../mg/images/gallery/kwek.jpg 1x, 
                                    ../../../mg/images/gallery/kwek.jpg 2x" alt="">
                    </a>
                </div> <!-- end gallery-items__item -->
    
                <div class="gallery-items__item grid-cols__column">
                    <a href="../../../mg/images/gallery/bingka.jpg" class="gallery-items__item-thumb glightbox">
                        <img src="../../../mg/images/gallery/bingka.jpg" 
                            srcset="../../../mg/images/gallery/bingka.jpg 1x, 
                                    ../../../mg/images/gallery/bingka.jpg 2x " alt="">
                    </a>
                </div> <!-- end gallery-items__item -->
    
                <div class="gallery-items__item grid-cols__column">
                    <a href="../../../mg/images/gallery/suman.jpg" class="gallery-items__item-thumb glightbox">
                        <img src="../../../mg/images/gallery/suman.jpg" 
                            srcset="../../../mg/images/gallery/suman.jpg 1x, 
                                    ../../../mg/images/gallery/suman.jpg 2x" alt="">
                    </a>
                </div> <!-- end gallery-items__item -->
    
                <div class="gallery-items__item grid-cols__column">
                    <a href="../../../mg/images/gallery/maja.jpg" class="gallery-items__item-thumb glightbox">
                        <img src="../../../mg/images/gallery/maja.jpg" 
                            srcset="../../../mg/images/gallery/maja.jpg 1x, 
                                    ../../../mg/images/gallery/maja.jpg 2x" alt="">
                    </a>
                </div> <!-- end gallery-items__item -->

                <div class="gallery-items__item grid-cols__column">
                    <a href="../../../mg/images/gallery/sapin2.jpg" class="gallery-items__item-thumb glightbox">
                        <img src="../../../mg/images/gallery/sapin2.jpg" 
                            srcset="../../../mg/images/gallery/sapin2.jpg 1x, 
                                    ../../../mg/images/gallery/sapin2.jpg 2x" alt="">
                    </a>
                </div> <!-- end gallery-items__item -->
    
                <div class="gallery-items__item grid-cols__column">
                    <a href="../../../mg/images/gallery/biko.jpg" class="gallery-items__item-thumb glightbox">
                        <img src="../../../mg/images/gallery/biko.jpg" 
                            srcset="../../../mg/images/gallery/biko.jpg 1x, 
                                    ../../../mg/images/gallery/biko.jpg 2x" alt="">
                    </a>
                </div> <!-- end gallery-items__item -->
    
                <div class="gallery-items__item grid-cols__column">
                    <a href="../../../mg/images/gallery/adobo.jpg" class="gallery-items__item-thumb glightbox">
                        <img src="../../../mg/images/gallery/adobo.jpg" 
                            srcset="../../../mg/images/gallery/adobo.jpg 1x, 
                                    ../../../mg/images/gallery/adobo.jpg 2x" alt="">
                    </a>
                </div> <!-- end gallery-items__item -->
    
                <div class="gallery-items__item grid-cols__column">
                    <a href="../../../mg/images/gallery/menudo.jpg" class="gallery-items__item-thumb glightbox">
                        <img src="../../../mg/images/gallery/menudo.jpg" 
                            srcset="../../../mg/images/gallery/menudo.jpg 1x, 
                                    ../../../mg/images/gallery/menudo.jpg 2x" alt="">
                    </a>
                </div> <!-- end gallery-items__item -->

                  <div class="gallery-items__item grid-cols__column">
                    <a href="../../../mg/images/gallery/sinigang.jpg" class="gallery-items__item-thumb glightbox">
                        <img src="../../../mg/images/gallery/sinigang.jpg" 
                            srcset="../../../mg/images/gallery/sinigang.jpg 1x, 
                                    ../../../mg/images/gallery/sinigang.jpg 2x" alt="">
                    </a>
                </div> <!-- end gallery-items__item -->

                  <div class="gallery-items__item grid-cols__column">
                    <a href="../../../mg/images/gallery/kare2.jpg" class="gallery-items__item-thumb glightbox">
                        <img src="../../../mg/images/gallery/kare2.jpg" 
                            srcset="../../../mg/images/gallery/kare2.jpg 1x, 
                                    ../../../mg/images/gallery/kare2.jpg 2x" alt="">
                    </a>
                </div> <!-- end gallery-items__item -->

                  <div class="gallery-items__item grid-cols__column">
                    <a href="../../../mg/images/gallery/manok.jpg" class="gallery-items__item-thumb glightbox">
                        <img src="../../../mg/images/gallery/manok.jpg" 
                            srcset="../../../mg/images/gallery/manok.jpg 1x, 
                                    ../../../mg/images/gallery/manok.jpg 2x" alt="">
                    </a>
                </div> <!-- end gallery-items__item -->

                  <div class="gallery-items__item grid-cols__column">
                    <a href="../../../mg/images/gallery/halo2.jpg" class="gallery-items__item-thumb glightbox">
                        <img src="../../../mg/images/gallery/halo2.jpg" 
                            srcset="../../../mg/images/gallery/halo2.jpg 1x, 
                                    ../../../mg/images/gallery/halo2.jpg 2x" alt="">
                    </a>
                </div> <!-- end gallery-items__item -->

                 <div class="gallery-items__item grid-cols__column">
                    <a href="../../../mg/images/gallery/leche.jpg" class="gallery-items__item-thumb glightbox">
                        <img src="../../../mg/images/gallery/leche.jpg" 
                            srcset="../../../mg/images/gallery/leche.jpg 1x, 
                                    ../../../mg/images/gallery/leche.jpg 2x" alt="">
                    </a>
                </div> <!-- end gallery-items__item -->

                 <div class="gallery-items__item grid-cols__column">
                    <a href="../../../mg/images/gallery/turon.jpg" class="gallery-items__item-thumb glightbox">
                        <img src="../../../mg/images/gallery/turon.jpg" 
                            srcset="../../../mg/images/gallery/turon.jpg 1x, 
                                    ../../../mg/images/gallery/turon.jpg 2x" alt="">
                    </a>
                </div> <!-- end gallery-items__item -->

                <div class="gallery-items__item grid-cols__column">
                    <a href="../../../mg/images/gallery/ube.jpg" class="gallery-items__item-thumb glightbox">
                        <img src="../../../mg/images/gallery/ube.jpg" 
                            srcset="../../../mg/images/gallery/ube.jpg , 
                                    ../../../mg/images/gallery/ube.jpg " alt="">
                    </a>
                </div> <!-- end gallery-items__item -->

                <div class="gallery-items__item grid-cols__column">
                    <a href="../../../mg/images/gallery/sorbetes.jpg" class="gallery-items__item-thumb glightbox">
                        <img src="../../../mg/images/gallery/sorbetes.jpg" 
                            srcset="../../../mg/images/gallery/sorbetes.jpg 1x, 
                                    ../../../mg/images/gallery/sorbetes.jpg 2x" alt="">
                    </a>
                </div> <!-- end gallery-items__item -->
                
    
    
                
            </div> <!-- end grid-list-items -->

        </section> <!-- end s-gallery -->  


        <!-- # testimonials
        ================================================== -->
        <section id="testimonials" class="container s-testimonials">

            <div class="row s-testimonials__content">
                <div class="column xl-12">

                    <h3 class="testimonials-title u-text-center">Our Members</h3>
    
                    <div class="swiper-container testimonials-slider">    
                        <div class="swiper-wrapper">

                            <div class="testimonials-slider__slide swiper-slide">
                                <div class="testimonials-slider__author">
                                    <img src="../../../mg/images/gallery/mg3.jpg" alt="Author image" class="testimonials-slider__avatar">
                                    <cite class="testimonials-slider__cite">
                                        Labadia, Mary Grace
                                        <span>CEO</span>
                                    </cite>
                                </div>
                                <p>
                               
                                </p>
                            </div> <!-- end testimonials-slider__slide -->
            
                            <div class="testimonials-slider__slide swiper-slide">
                                <div class="testimonials-slider__author">
                                    <img src="../../../mg/images/gallery/khen.jpg" alt="Author image" class="testimonials-slider__avatar">
                                    <cite class="testimonials-slider__cite">
                                        Yangkin, Khen
                                        <span>WEBSITE DEVELOPER</span>
                                    </cite>
                                </div>
                                <p>
                                
                                </p>
                            </div> <!-- end testimonials-slider__slide -->
            
                            <div class="testimonials-slider__slide swiper-slide">
                                <div class="testimonials-slider__author">
                                    <img src="../../../mg/images/gallery/achelle.jpg" alt="Author image" class="testimonials-slider__avatar">
                                    <cite class="testimonials-slider__cite">
                                        Pelomino, Rachelle
                                        <span>CONTENT WRITER</span>
                                    </cite>
                                </div>
                                <p>
                                
                                </p>
                            </div> <!-- end testimonials-slider__slide -->
    
                            <div class="testimonials-slider__slide swiper-slide">
                                <div class="testimonials-slider__author">
                                    <img src="../../../mg/images/gallery/author.jpg" alt="Author image" class="testimonials-slider__avatar">
                                    <cite class="testimonials-slider__cite">
                                        Gesim, Jayford
                                        <span>PHOTOGRAPHER</span>
                                    </cite>
                                </div>
                                <p>
                               
                                </p>
                            </div> <!-- end testimonials-slider__slide -->
        
                        </div> <!-- end swiper-wrapper -->
    
                        <div class="swiper-pagination"></div>
    
                    </div> <!-- end testimonials-slider -->
    
                </div> <!-- end column -->
            </div> <!-- end s-testimonials__content -->

        </section> <!-- end s-testimonials --> 


        

        
        <!-- # footer 
        ================================================== -->
        <footer id="footer" class="container s-footer">  
            
            <div class="row s-footer__top row-x-center">
                <div class="column xl-6 lg-8 md-10 footer-block footer-newsletter">                  
    
                    <h5>
                    Subscribe to our mailing list for <br>
                    updates, news, and exclusive offers.
                    </h5>
    
                    <div class="subscribe-form">
                        <form id="mc-form" class="mc-form">
                            <div class="mc-input-wrap">
                                <input type="email" name="EMAIL" id="mce-EMAIL" placeholder="Your Email Address" title="The domain portion of the email address is invalid (the portion after the @)." pattern="^([^\x00-\x20\x22\x28\x29\x2c\x2e\x3a-\x3c\x3e\x40\x5b-\x5d\x7f-\xff]+|\x22([^\x0d\x22\x5c\x80-\xff]|\x5c[\x00-\x7f])*\x22)(\x2e([^\x00-\x20\x22\x28\x29\x2c\x2e\x3a-\x3c\x3e\x40\x5b-\x5d\x7f-\xff]+|\x22([^\x0d\x22\x5c\x80-\xff]|\x5c[\x00-\x7f])*\x22))*\x40([^\x00-\x20\x22\x28\x29\x2c\x2e\x3a-\x3c\x3e\x40\x5b-\x5d\x7f-\xff]+|\x5b([^\x0d\x5b-\x5d\x80-\xff]|\x5c[\x00-\x7f])*\x5d)(\x2e([^\x00-\x20\x22\x28\x29\x2c\x2e\x3a-\x3c\x3e\x40\x5b-\x5d\x7f-\xff]+|\x5b([^\x0d\x5b-\x5d\x80-\xff]|\x5c[\x00-\x7f])*\x5d))*(\.\w{2,})+$" required>
                                <input type="submit" name="subscribe" value="Subscribe" class="btn btn--primary">
                                <!-- <div style="position: absolute; left: -5000px;" aria-hidden="true"><input type="text" name="b_cdb7b577e41181934ed6a6a44_9a91cfe7b3" tabindex="-1" value=""></div> -->
                            </div> 
                            <div class="mc-status"></div>
                        </form>
                    </div> <!-- end subscribe-form -->

                </div> <!-- end footer-newsletter -->
            </div> <!-- end s-footer__top -->         

            <div class="row s-footer__main">             
                <div class="column xl-3 lg-12 footer-block s-footer__main-start">     

                    <div class="s-footer__logo">
                        <a class="logo" href="/">
                            <img src="../../../mg/images/gallery/logo.png" alt="Dashboardpage">
                        </a>
                    </div>  

                    <ul class="s-footer__social social-list">
                        <li>
                            <a href="https://www.facebook.com/marygrace.labadia.56" target="_blank" rel="noopener">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" style="fill:rgba(16, 107, 186, 1)"><path d="M20,3H4C3.447,3,3,3.448,3,4v16c0,0.552,0.447,1,1,1h8.615v-6.96h-2.338v-2.725h2.338v-2c0-2.325,1.42-3.592,3.5-3.592 c0.699-0.002,1.399,0.034,2.095,0.107v2.42h-1.435c-1.128,0-1.348,0.538-1.348,1.325v1.735h2.697l-0.35,2.725h-2.348V21H20 c0.553,0,1-0.448,1-1V4C21,3.448,20.553,3,20,3z"></path></svg>
                                <span class="u-screen-reader-text">Facebook</span>
                            </a>
                        </li>
                        <li>
                            <a href="#0">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" style="fill: rgba(0, 0, 0, 1)"><path d="m20.665 3.717-17.73 6.837c-1.21.486-1.203 1.161-.222 1.462l4.552 1.42 10.532-6.645c.498-.303.953-.14.579.192l-8.533 7.701h-.002l.002.001-.314 4.692c.46 0 .663-.211.921-.46l2.211-2.15 4.599 3.397c.848.467 1.457.227 1.668-.785l3.019-14.228c.309-1.239-.473-1.8-1.282-1.434z"></path></svg>
                                <span class="u-screen-reader-text">Telegram</span>
                            </a>
                        </li>
                        <li>
                            <a href="#0">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" style="fill:rgba(0, 0, 0, 1)"><path d="M11.999,7.377c-2.554,0-4.623,2.07-4.623,4.623c0,2.554,2.069,4.624,4.623,4.624c2.552,0,4.623-2.07,4.623-4.624 C16.622,9.447,14.551,7.377,11.999,7.377L11.999,7.377z M11.999,15.004c-1.659,0-3.004-1.345-3.004-3.003 c0-1.659,1.345-3.003,3.004-3.003s3.002,1.344,3.002,3.003C15.001,13.659,13.658,15.004,11.999,15.004L11.999,15.004z"></path><circle cx="16.806" cy="7.207" r="1.078"></circle><path d="M20.533,6.111c-0.469-1.209-1.424-2.165-2.633-2.632c-0.699-0.263-1.438-0.404-2.186-0.42 c-0.963-0.042-1.268-0.054-3.71-0.054s-2.755,0-3.71,0.054C7.548,3.074,6.809,3.215,6.11,3.479C4.9,3.946,3.945,4.902,3.477,6.111 c-0.263,0.7-0.404,1.438-0.419,2.186c-0.043,0.962-0.056,1.267-0.056,3.71c0,2.442,0,2.753,0.056,3.71 c0.015,0.748,0.156,1.486,0.419,2.187c0.469,1.208,1.424,2.164,2.634,2.632c0.696,0.272,1.435,0.426,2.185,0.45 c0.963,0.042,1.268,0.055,3.71,0.055s2.755,0,3.71-0.055c0.747-0.015,1.486-0.157,2.186-0.419c1.209-0.469,2.164-1.424,2.633-2.633 c0.263-0.7,0.404-1.438,0.419-2.186c0.043-0.962,0.056-1.267,0.056-3.71s0-2.753-0.056-3.71C20.941,7.57,20.801,6.819,20.533,6.111z M19.315,15.643c-0.007,0.576-0.111,1.147-0.311,1.688c-0.305,0.787-0.926,1.409-1.712,1.711c-0.535,0.199-1.099,0.303-1.67,0.311 c-0.95,0.044-1.218,0.055-3.654,0.055c-2.438,0-2.687,0-3.655-0.055c-0.569-0.007-1.135-0.112-1.669-0.311 c-0.789-0.301-1.414-0.923-1.719-1.711c-0.196-0.534-0.302-1.099-0.311-1.669c-0.043-0.95-0.053-1.218-0.053-3.654 c0-2.437,0-2.686,0.053-3.655c0.007-0.576,0.111-1.146,0.311-1.687c0.305-0.789,0.93-1.41,1.719-1.712 c0.534-0.198,1.1-0.303,1.669-0.311c0.951-0.043,1.218-0.055,3.655-0.055c2.437,0,2.687,0,3.654,0.055 c0.571,0.007,1.135,0.112,1.67,0.311c0.786,0.303,1.407,0.925,1.712,1.712c0.196,0.534,0.302,1.099,0.311,1.669 c0.043,0.951,0.054,1.218,0.054,3.655c0,2.436,0,2.698-0.043,3.654H19.315z"></path></svg>
                                <span class="u-screen-reader-text">Instagram</span>
                            </a>
                        </li>
                       
                    </ul> <!--end s-footer__social -->
                    

                </div> <!-- end s-footer__main-start -->
                

                <div class="column xl-9 lg-12 s-footer__main-end grid-cols grid-cols--wrap">

                    <div class="grid-cols__column footer-block">
                        <h6>Location</h6>
                        <p>
                        Mantalongon, Dalaguete, Cebu <br>
                        6022, besides bigmack
                        </p>
                    </div>
                    
                    <div class="grid-cols__column footer-block">     
                        <h6>Contacts</h6>
                        <ul class="link-list">
                            <li><a href="mailto:#0">labadzmg@gmail.com</a></li>
                            <li><a href="tel:+2135551212">09457242165</a></li>
                        </ul> 
                    </div>
                    
                    <div class="grid-cols__column footer-block">                   
                        <h6>Opening Hours</h6>
                        <ul class="opening-hours">
                            <li><span class="opening-hours__days">Weekdays</span><span class="opening-hours__time">10:00am - 9:00pm</span></li>
                            <li><span class="opening-hours__days">Weekends</span><span class="opening-hours__time">9:00am - 10:00pm</span></li>
                        </ul> 
                    </div>  

                </div> <!-- s-footer__main-end -->                  

            </div> <!-- end  s-footer__main-content -->                 
            
            <div class="row s-footer__bottom">       
                
                <div class="column xl-6 lg-12">
                    <p class="ss-copyright">
                        <span>© graceful delights 2025</span> 
                        <span>Designed by <a href="https://www.facebook.com/khen.yangkin">  Khen</a></span>
                    
                              Photograph by <a href="https://www.facebook.com/jeyfourd.2000">   Jayfourd</a>
                    </p>
                </div>

            </div> <!-- end s-footer__bottom -->          

            <div class="ss-go-top">
                <a class="smoothscroll" title="Back to Top" href="#top">                 
                    <svg clip-rule="evenodd" fill-rule="evenodd" stroke-linejoin="round" stroke-miterlimit="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="m14.523 18.787s4.501-4.505 6.255-6.26c.146-.146.219-.338.219-.53s-.073-.383-.219-.53c-1.753-1.754-6.255-6.258-6.255-6.258-.144-.145-.334-.217-.524-.217-.193 0-.385.074-.532.221-.293.292-.295.766-.004 1.056l4.978 4.978h-14.692c-.414 0-.75.336-.75.75s.336.75.75.75h14.692l-4.979 4.979c-.289.289-.286.762.006 1.054.148.148.341.222.533.222.19 0 .378-.072.522-.215z" fill-rule="nonzero"/></svg>
                </a>                                
                <span>Back To Top</span>   
            </div> <!-- end ss-go-top -->
            
        </footer> <!-- end s-footer -->

    </div> <!-- end page-wrap -->


    <!-- Java Script
    ================================================== -->
    <script src="../../../mg/js/plugins.js"></script>
    <script src="../../../mg/js/main.js"></script>

</body>
</html>
                </div>
            </div>
        </div>
    </div>

