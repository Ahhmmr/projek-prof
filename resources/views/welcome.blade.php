<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyProfile</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="/bootstrap-icons-1.13.1/bootstrap-icons.min.css">
</head>

<body class="overflow-x-hidden">
    <div class="w-full h-20 flex absolute top-0 ">
        <h1 class="absolute text-4xl font-bold left-[8rem] top-2 bg-clip-text text-transparent bg-gradient-to-tr from-pink-800 via-red-600 to-red-400">MARS</h1>
        <ul class="flex space-x-4 p-4 gap-2 font-bold object-center mx-[500px]">
            <li><a href="#MySelf" class="undrl">MySelf</a></li>
            <li>.</li>
            <li><a href="#MyArt" class="undrl">MyArt</a></li>
            <li>.</li>
            <li><a href="#MyContact" class="undrl">MyContact</a></li>
        </ul>
        <button class="w-16 h-6 rounded-full bg-black absolute right-12 top-[16px] text-white font-semibold"><label for="">Hello</label></button>
    </div>
    <section class="panel blip">
        <div>
            <div class="mx-36 my-44">
                <p class="font-bold mx-10">. for the visitor</p>
                <h1 class="font-bold text-7xl">Welcome to</h1>
                <h1 class="font-bold text-6xl mx-2">MyPage</h1>
                <p class="font-semibold my-5 mx-3">
                    Inside this web is just only about myself,
                    and i try to make it cool<br> 'couse i'm a cool person too!
                </p>
                <a href="" class="font-bold underline mx-3 my-4">Read More</a>
            </div>
            <div>
                <div class="absolute top-[350px] right-9 blur-2xl w-60 h-60 rounded-full bg-sky-300">
                    <div class="absolute top-[100px] right-52 blur-xl w-24 h-24 rounded-full bg-rose-600"></div>
                </div>
                <div class="absolute top-[230px] right-60 blur-2xl w-80 h-80 rounded-full bg-orange-300"></div>
                <div class="absolute top-[250px] right-32 blur-2xl w-60 h-60 rounded-full bg-pink-500"></div>
                <div class="absolute top-[200px] right-56 blur-2xl w-32 h-32 rounded-full bg-purple-400"></div>
                <div class="absolute top-[220px] right-24 blur-2xl w-32 h-32 rounded-full bg-purple-700"></div>
                <div class="absolute top-[180px] right-80 blur-3xl w-32 h-32 rounded-full bg-red-500"></div>
                <div class="absolute top-[238px] right-[482px] blur-2xl w-32 h-32 rounded-full bg-amber-300"></div>
            </div>
        </div>
        <div class="flex gap-4">
            <div class="absolute right-[470px] top-[240px] w-16 h-16 bg-white/40 border border-white/30 backdrop-blur-lg rounded-xl ">
            </div>
            <img src="/image/IMG_20251210_040549.png" alt="" class="absolute opacity-90 right-[441.7px] top-[216px] h-28 w-28">
            <div class="absolute right-36 top-[240px] w-80 h-52 bg-white/20 border border-white/20 backdrop-blur-lg rounded-xl">
                <div class="absolute text-white my-12 mx-24 w-40 h-20">
                    <h3 class="font-bold text-xl" id="singer"></h3>
                    <h4 class="mx-8 font-semibold my-1" id="songy"></h4>
                </div>
                <div class="cursor-pointer mx-[45px] my-[120px] absolute">
                    <div class="h-2 w-[230px] bg-gray-600/40 rounded-full overflow-hidden" id="player-progres">
                        <div class="h-4 w-4 absolute top-1/2 -translate-y-1/2 bg-white rounded-full left-[0%] shadow-md" id="round"></div>
                        <div class="w-[0%] h-full bg-gradient-to-r from-lime-500 via-lime-400 to-sky-300 " id="progres">
                            <span id="currentTime"></span>
                            <span id="duration"></span>
                        </div>
                    </div>
                </div>
                <div class="cursor-pointer w-9 h-9 rounded-full bg-white/80 mx-36 my-36 relative active:scale-90 transition-transform duration-200 active:shadow-xl">
                    <img src="/image/play-fill.svg" alt="" id="play" class="w-8 h-8 mx-[2px] my-[2px] absolute">
                </div>
            </div>
        </div>
    </section>
    <script href="../js/app.js"></script>
    <section class="panel pb-0 h-[1400px]" id="MySelf">
        <div class="blup gap-20" id="">
            <div class="hpx my-[200px] w-full h-[1400px] flex justify-center bg-[#dddac1] z-10 relative pt-20 pb-0 overflow-hidden" id="blup">
                <div class="w-36 h-36 z-20 top-[199px] rounded-full bg-gradient-to-b from-yellow-400 via-orange-400 to-orange-600  blur-xl my-auto mx-auto absolute">
                    <div class="w-20 h-20 z-10 rounded-full bg-[#f53404] my-5 mx-auto"></div>
                </div>
                
                <div class="w-56 h-56 z-20 top-[230px] right-[620px] rounded-full bg-gradient-to-r from-orange-400 via-red-500 to-yellow-300 blur-xl my-auto mx-auto absolute">
                    <div class="w-32 h-32 z-10 rounded-full bg-gradient-to-r from-orange-400 via-orange-500 to-amber-400 my-5 mx-auto"></div>
                </div>
                <div class="w-36 h-36 z-20 top-[127px] right-[750px] rounded-full bg-gradient-to-t from-redd to-amber-400 blur-xl my-auto mx-auto absolute">
                    <div class="w-20 h-20 z-10 rounded-full bg-[#f53404] my-5 mx-auto"></div>
                </div>
                <div class="w-44 h-44 z-20 top-[120px] left-[750px] rounded-full bg-gradient-to-r from-yell via-orr to-red-600 blur-xl my-auto mx-auto absolute">
                    <div class="w-28 h-28 z-10 rounded-full bg-gradient-to-r from-orange-300 to-red-600 my-5 mx-auto"></div>
                </div>
                <div class="w-32 h-32 z-20 top-[170px] left-[710px] rounded-full bg-gradient-to-r from-yell via-orr to-red-600 blur-2xl my-auto mx-auto absolute">
                    <div class="w-28 h-28 z-10 rounded-full bg-gradient-to-r from-orange-300 to-red-600 my-5 mx-auto"></div>
                </div>
                <h1 class="text-white z-50 text-8xl font-bold absolute my-28 wit" id="blup">MySelf</h1>
                <section class="">
                    <div class="loker my-[800px] w-full h-[500px] relative flex justify-center gap-10">
                        <div id="contain" class="contain perspective-1000">
                            <div class="card1 w-52 h-80 rounded-2xl bg-gradient-to-tr from-red-800 via-red-600 to-red-500 overflow-hidden relative shadow-xl transition-transform duration-200 ease-in-out" id="card1">
                                <img src="/image/sedesem2.png" alt="" class="h-96 w-60 top-3 absolute object-cover">
                                <div id="sedeh"></div>
                            </div>
                        </div>
                        <div id="contain2" class="contain perspective-1000">
                            <div class="card1 w-52 h-80 rounded-2xl bg-gradient-to-tr from-blue-900 via-blue-500 to-blue-300 overflow-hidden relative shadow-xl transition-transform duration-200 ease-in-out" id="card2">
                                <img src="/image/sedesem1.png" alt="" class="h-96 w-96 absolute object-cover grayscale">
                                <div id="sempe"></div>
                            </div>
                        </div>
                        <div class="contain3 perspective-1000" id="contain3">
                            <div class="card1 w-52 h-80 rounded-2xl bg-gradient-to-tr from-[#4b5563] via-[#9ca3af] to-[#e5e7eb] overflow-hidden relative shadow-xl transition-transform duration-200 ease-in-out" id="card3">
                                <img src="/image/sema.jpg" alt="" class="h-full w-full top-6 object-cover absolute brightness-[0.6] grayscale contrast-90 saturate-90">
                                <div id="sema"></div>
                            </div>
                        </div>
                        <h1 class="exp absolute my-96 text-xl mx-auto leading-tight"><span>SOME</span> <span>PICTURE</span> <span>OF</span> <span>ME</span> <span>WHEN</span> <span>I WAS</span> <span>SCHOOL</span></h1>
                        
                    </div>
                </section>
            </div>
        </div>
    </section>
    <section class="scene h-[700px] relative w-full overflow-hidden bg-black">
        <h1 class="hed1 absolute bottom-[250px] left-[330px] text-8xl z-10 font-serif text-white">College</h1>
        <div class="pic flex justify-center w-full top-32 absolute z-40">
            <img src="/image/collage.png" alt="" class=" mx-auto w-96">
            <div id="colag"></div>
        </div>
        <h1 class="hed2 absolute text-8xl bottom-[247px] right-[350px] z-20 font-serif text-white">Student</h1>
        <h1 class="hed3 absolute font-bold text-5xl bottom-[330px] left-[380px] ">
            <span>Major</span>
            <span>in</span>
            <span>Computer</span>
            <span>Science</span>
        </h1>
        <p class="ket font-semibold absolute top-96 leading-tight left-[385px] text-sm">
            I enjoy building front-end website,<br> 
            especially ones that use scroll-based animations.<br>
            I'm also interested in robotics -I've always dreamed of <br>
            creating a real-life Gundam. Additionally, i have a <br>
            strong interest in mathematics.
        </p>
        <div id="skills">
            @foreach($skills as $skill)
                <div class="dabes absolute right-[380px] top-96 text-lg font-bold align-right leading-tight">
                    <h1>{{$skill->name}}</h1>
                    <p>{{$skill->level}}</p>
                </div>
            @endforeach
        </div>
        <img src="/image/ic1.png" alt="" class="ic1 h-16 w-16 rounded-xl absolute right-64 bottom-56">
        <img src="/image/ic2.png" alt="" class="ic2 h-20 w-20 rounded-xl absolute left-80 top-28">
        <img src="/image/ic3.jpg" alt="" class="ic3 h-16 w-16 rounded-xl absolute left-56 top-96">
        <img src="/image/ic5.png" alt="" class="ic5 h-12 w-12 rounded-xl absolute top-80 right-44">
    </section>
    <section class="horiz bg-black w-[100%] h-[250vh] relative" id="MyArt">
        <div class="axis absolute flex items-center left-0 w-[700vw] h-[100vh] will-change-transform top-0">
            <h1 class="text-white m-0 w-[100%] text-center text-[35vw] font-serif">
                Lets Move to MyArt
            </h1>
            <div class="card" id="carda">
                <img src="/image/p1.jpg" alt="" class="op">
            </div>
            <div class="card" id="card-2">
                <img src="/image/p2.jpg" alt="" class="op">
            </div>
            <div class="card" id="card-3">
                <img src="/image/p3.jpg" alt="" class="op">
            </div>
            <div class="card" id="card-4">
                <img src="/image/p4.jpg" alt="" class="op">
            </div>
        </div>  
    </section>
    <section class="cardv relative w-[100%] h-[150vh] transform-none">
        <h1 class="lok absolute text-5xl font-bold top-[350px] left-10">I LIKE</h1>
        <h1 class="lok absolute text-5xl font-bold top-[350px] right-10">TO DRAW</h1>
        <div class="absolute flex justify-center">
            <div class="cart">
                <div class="card-img"><img src="/image/d1.jpg" class="gbr" alt=""></div>
                <div class="card-content"><p>01</p></div>
            </div>
            <div class="cart">
                <div class="card-img"><img src="/image/d2.jpg" class="gbr" alt=""></div>
                <div class="card-content"><p>02</p></div>
            </div>
            <div class="cart">
                <div class="card-img"><img src="/image/d3.jpg" class="gbr" alt=""></div>
                <div class="card-content"><p>03</p></div>
            </div>
            <div class="cart">
                <div class="card-img"><img src="/image/d4.jpg" class="gbr" alt=""></div>
                <div class="card-content"><p>04</p></div>
            </div>
            <div class="cart">
                <div class="card-img"><img src="/image/d5.jpg" class="gbr" alt=""></div>
                <div class="card-content"><p>05</p></div>
            </div>
            <div class="cart">
                <div class="card-img"><img src="/image/d6.jpg" class="gbr" alt=""></div>
                <div class="card-content"><p>06</p></div>
            </div>
            <div class="cart">
                <div class="card-img"><img src="/image/d7.jpg" class="gbr" alt=""></div>
                <div class="card-content"><p>07</p></div>
            </div>
            <div class="cart">
                <div class="card-img"><img src="/image/d8.jpg" class="gbr" alt=""></div>
                <div class="card-content"><p>08</p></div>
            </div>
        </div>
    </section>
    <section class="relative w-[100%] h-[300vh] bg-black kil">
        <h1 class="lin text-9xl font-semibold left-72 top-72 text-white align-center absolute font-serif">Also Design</h1>
        <div id="suli"></div>
    </section>
    <section class="mas relative w-[100%] h-[250vh] bg-black flex justify-center align-center">
        <h1 class="las font-bold text-9xl font-sugoe text-white absolute">
            <span class="wrl">
                <span class="rl ml-4">FOR THOSE</span>
            </span>
            <span class="wrl">
                <span class="rl">WHO COME</span>
            </span>
            <span class="wrl">
                <span class="rl ml-44">AFTER</span>
            </span>
        </h1>
        <h1 class="las font-bold text-9xl font-sugoe text-white absolute top-[40rem]">
            <span class="krl">
                <span class="lr">DO YOU LIKE</span>
            </span>
            <span class="krl h-56">
                <span class="lr ml-36">MyPage?</span>
            </span>
        </h1>
        <div class="qrl absolute top-[70rem] left-96 w-28 h-28 block overflow-hidden hover:scale-90 active:scale-90 transition-transform duration-200">
            <img src="/image/thumb.svg" alt="" data-alt="/image/thumb-fill.svg" class="prl stiky cursor-pointer block translate-y-[120%]">
        </div>
        <div class="drl absolute top-[70rem] right-96 w-28 h-32 block overflow-hidden hover:scale-90 active:scale-90 transition-transform duration-200">
            <img src="/image/disthumb.svg" alt="" data-alt="/image/disthumb-fill.svg" class="zrl stiky cursor-pointer block translate-y-[120%] ">
        </div>
    </section>
    <section class="shot relative w-[100%] h-[1800px] bg-white bottom-0 " id="MyContact">
        <h1 class="log font-bold text-9xl font-sugoe text-black absolute left-10 top-44 z-50">
            <span class="jol">
                <span class="dol">THIS IS</span>
            </span>
            <span class="jol">
                <span class="dol stiky">MyContact</span>
            </span>
        </h1>
        <div class="kontk absolute bottom-[892px] z-50 right-10 text-black font-semibold font-sugoe text-5xl">
            <h1>Instagram: @ahhmmr_</h1>
            <h1>WhatsApp: +6281287193372</h1>
            <h1>Email: agambujang3@gmail.com</h1>
        </div>
        <div class="sev-path">
            <svg width="1727" height="1794" viewBox="0 0 1727 1794" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path id="path-se" d="M1692 1793.1C1692 1657.15 1647.21 1586.12 1535.64 1549.53C-1927.32 619.467 1692 354.307 1660.73 3.10425" stroke="#37D3FE" stroke-width="70"/>
            </svg>
        </div>
        <h1 class="text-black text-9xl font-bold absolute bottom-44 left-10 stp">THANK YOU</h1>
    </section>
</body>

</html>