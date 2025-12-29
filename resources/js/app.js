import './bootstrap';
import { gsap } from "gsap";
import ScrollTrigger from 'gsap/ScrollTrigger';
import Alpine from 'alpinejs';
import Lenis from "lenis";



window.Alpine = Alpine;

Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    const play = document.getElementById('play');
    const progres = document.getElementById('progres');
    const plyrProgs = document.getElementById('player-progres');
    const currentTime = document.getElementById('currentTime');
    const durat = document.getElementById('duration');
    const round = document.getElementById('round');
    const singer = document.getElementById('singer');
    const musik = document.getElementById('songy');
    const card = document.getElementById('card1');
    const card2 = document.getElementById('card2');
    const card3 = document.getElementById('card3');
    const container = document.getElementById('contain');
    const contain = document.getElementById('contain2');
    const cont = document.getElementById('contain3');
    ;
    const music = new Audio();
    const song = [
        { 
            path: '/image/Lumiere-Lorien Testard.mp3',
            artist: 'Lorien Testard',
            musName: 'Lumiere',
        },
        {
            path: '/image/Alicia-Lorien Testard.mp3',
            artist: 'Lorien Testart',
            musName: 'Alicia',
        }
    ];
    
    let musicIndex = 0;
    let isPlaying = false;
    
    function togglePlay(){
        if(isPlaying){
            pauseMusic();
        }else{
            playMusic();
        }
    }
    
    function playMusic(){
        isPlaying=true;
        play.src = "/image/pause-fill.svg";
        play.setAttribute('title','pause');
        music.play();
    }
    function pauseMusic(){
        isPlaying=false;
        play.src = "/image/play-fill.svg";
        play.setAttribute('title', 'play');
        music.pause();
    }
    function loadMusic(song){
        music.src=song.path;
        musik.textContent = song.musName;
        singer.textContent = song.artist;
    }
    function changeMusic(direction){
        musicIndex = (musicIndex + direction + song.length) % song.length;
        loadMusic(song[musicIndex]);
        playMusic();
    }
    function updateprogressBar(){
        const {duration, currentTime} = music;
        const progressPercent = (currentTime/duration)*100;
        progres.style.width= `${progressPercent}%`;
    
        const formatTime = (time) => String(Math,floor(time)).padStart(2, '0');
        durat.textContent=`${formatTime(duration/60)}:${formatTime(duration%60)}`;
        currentTime.textContent=`${formatTime(currentTime/60)}:${formatTime(currentTime%60)}`;
    
    }
    function setProgressBar(e){
        const width = plyrProgs.clientWidth;
        const clickX = e.offsetX;
        music.currentTime = (clickX / width)*music.duration;
    }
    play.addEventListener('click', togglePlay);
    plyrProgs.addEventListener('click', setProgressBar);
    music.addEventListener('timeupdate', updateprogressBar);
    music.addEventListener('ended', () => changeMusic(1));
    music.addEventListener('timeupdate', ()=>{
        const percent = (music.currentTime/music.duration)*100;
        round.style.left = `calc(${percent}% - 8px)`;
    });
    loadMusic(song[musicIndex]);

    container.addEventListener('mousemove', (e) => {
        const rect = card.getBoundingClientRect();
        const x = e.clientX - rect.left - rect.width / 2;
        const y = e.clientY - rect.top - rect.height / 2;
        const rotateX = (y / rect.height) * 40;
        const rotateY = (x / rect.width) * 40;
        card.style.transform = `rotateX(${-rotateX}deg) rotateY(${rotateY}deg)`;
    })
    container.addEventListener('mouseleave', () => {
        card.style.transform = 'rotateX(0deg) rotateY(0deg)';
    })
    
    contain.addEventListener('mousemove', (e) => {
        const rect = card2.getBoundingClientRect();
        const x = e.clientX - rect.left - rect.width / 2;
        const y = e.clientY - rect.top - rect.height / 2;
        const rotateX = (y / rect.height) * 40;
        const rotateY = (x / rect.width) * 40;
        card2.style.transform = `rotateX(${-rotateX}deg) rotateY(${rotateY}deg)`;
    })
    contain.addEventListener('mouseleave', () => {
        card2.style.transform = 'rotateX(0deg) rotateY(0deg)';
    })
    
    cont.addEventListener('mousemove', (e) => {
        const rect = card3.getBoundingClientRect();
        const x = e.clientX - rect.left - rect.width / 2;
        const y = e.clientY - rect.top - rect.height / 2;
        const rotateX = (y / rect.height) * 40;
        const rotateY = (x / rect.width) * 40;
        card3.style.transform = `rotateX(${-rotateX}deg) rotateY(${rotateY}deg)`;
    })
    cont.addEventListener('mouseleave', () => {
        card3.style.transform = 'rotateX(0deg) rotateY(0deg)';
    })
    
    gsap.registerPlugin(ScrollTrigger);
    gsap.from(".wit", {
        y: 90,
        opacity: 0,
        scrollTrigger: {
            trigger: ".wit",
            start: "top 80%",
            scrub: true
        }
    })

    const tl = gsap.timeline({
        scrollTrigger: {
            trigger: ".wit",
            start: "top center",
            scrub: true,
            pin: true,
            end: "+=500",
            anticipatePin: 1,
        }
    })
    tl.from(".card1", {
        xPercent: 150,
        opacity: 0,
        stagger: 0.3,
        ease: "power3.out"
    })


    gsap.to(".exp span",{
        y: 0,
        opacity: 1,
        stagger: 0.05,
        duration: 0.3,
        ease: "power2.out",
        scrollTrigger: {
            trigger: ".exp",
            start: "top 95%",
            toggleActions: "play none none reverse"
        }
    })

    const bl = gsap.timeline({
        scrollTrigger: {
            trigger: ".scene",
            start: "top top",
            end: "bottom top",
            scrub: true,
            pin: true,
        }
    })
    bl.to(".scene", {
        backgroundColor: "#fff",
        duration: 0.05
    }, 0.02)
    bl.to(".hed1, .hed2", {
        color: "#000",
        duration: 0.5
    }, 0.02)
    bl.from(".pic img", {
        scale: 0,
        ease: "none",
    }, 0)
    bl.to(".hed1", {
        xPercent: -250,
        ease: "none"
    }, 0)
    bl.to(".hed2", {
        xPercent: 250,
        ease: "none"
    }, 0)
    bl.to(".pic img", {
        scale: 1,
        ease: "none"
    }, 0)
    bl.from(".ic1", {
        opacity: 0,
        y: 100,
        x: 50,
        duration: 2
    })
    bl.from(".ic2", {
        opacity: 0,
        y: -100,
        x: 50,
        duration: 2
    }, "<")
    bl.from(".ic3", {
        opacity: 0,
        x: 100,
        duration: 2
    }, "<")
    bl.from(".ic5", {
        opacity: 0,
        y: 100,
        x: 50,
        duration: 2
    }, "<")
    bl.from(".hed3 span", {
        opacity: 0,
        stagger: 0.15,
        ease: "power2.out"
    }, ">")
    bl.to(".hed3 span", {
        opacity: 1,
        y: 0,
        x: 0,
        duration: 1,
        stagger: 0.15,
        ease: "power2.out",
        
    }, ">")
    bl.fromTo(".ket", {
        y: 120, opacity: 0
    },
    {
        y: 0,opacity: 1, duration: 0.9, ease: "back.out(2.2)"
    })
    bl.fromTo(".dabes", {
        y: 120, opacity: 0
    },
    {
        y: 0,opacity: 1, duration: 0.9, ease: "back.out(2.2)"
    })
    bl.to(".pic img", {
        yPercent: 450,
        duration: 4
    })
    bl.to(".ket", {
        opacity: 0
    }, ">")
    bl.to(".dabes", {
        opacity: 0
    }, ">")
    bl.to(".ic1", {
        opacity: 0,
        y: 100,
        x: 50,
        duration: 2
    })
    
    bl.to(".ic2", {
        opacity: 0,
        y: -200,
        x: -50,
        duration: 2
    }, "<")
    bl.to(".ic3", {
        opacity: 0,
        x: 100,
        duration: 2
    }, "<")
    bl.to(".ic5", {
        opacity: 0,
        y: -200,
        x: 50,
        duration: 2
    }, "<")
    bl.to(".hed3", {
        scale: 250,
        xPercent: -310,
        transformOrigin: "50% 50%",
        duration: 5
    })
    
});
document.addEventListener('DOMContentLoaded', function() {
    const cards = [
        {id: "#carda", endTranslateX: -3000, rotate: 50},
        {id: "#card-2", endTranslateX: -1000, rotate: -30},
        {id: "#card-3", endTranslateX: -2000, rotate: 60},
        {id: "#card-4", endTranslateX: -1500, rotate: -30}
    ];
    ScrollTrigger.create({
        trigger: ".axis",
        start: "top top",
        end: "+=900vh",
        scrub: 1,
        pin: true,
        onUpdate: (self) => {
            gsap.to(".axis", {
                x: `${-600 * self.progress}vw`,
                duration: 0.5,
                ease: "power3.out"

            });
        }
    })
    cards.forEach((card) => {
        ScrollTrigger.create({
            trigger: card.id,
            start: "top top",
            end: "+=1000vh",
            scrub: 1,
            onUpdate: (self) => {
                gsap.to(card.id, {
                    x: `${card.endTranslateX * self.progress}px`,
                    rotate: `${card.rotate * self.progress * 2}`,
                    duration: 0.5,
                    ease: "power3.out"
                })
            }
        })
    })
    

    const carts = gsap.utils.toArray(".cart");

    gsap.timeline({
        scrollTrigger: {
            trigger: ".cardv",
            start: "top top",
            end: "+=200%",
            scrub: true,
            pin: true
        }
    })
    .from(carts, {
        y: 150,
        opacity: 0,
        stagger: 0.7,
        ease: "power2.out"
    })
    .to(carts, {
        y: i => -i * 18,
        rotation: i => (i % 2 ? 3 : -3),
        stagger: 0.7,
        ease: "none"
    }, "<")
    .from(".lok", {
        y: 90,
        opacity: 0,
        duration: 0.9
    })
    .to(".lok", {
        y: 0,
        opacity: 1,
        duration: 0.9
    })

})
document.addEventListener('DOMContentLoaded', function() {

    gsap.from(".lin", {
        y: 100,
        opacity: 0,
        scrollTrigger: {
            trigger: ".lin",
            start: "top 80%",
            scrub: true
        }
        
    });

    const imejs = [
        "/image/hanni.png",
        "/image/mina.png",
        "/image/zee.png",
        "/image/elle.png"
    ];

    const suli = document.getElementById('suli');
    let activeIndex = 0;
    let isAnimating = false;
    const CARD_GAP = 100;
    let scrollAcumulator = 0;
    const SCROLL_THRESHOLD = 50;

    function init(){
        for (let i = 0; i<4; i++){
            createCard(i);
        }
        updateCards();
    }

    function createCard(index){
        const carx = document.createElement('div');

        carx.classList.add('carx');

        const imgIndex = (index + imejs.length * 100) % imejs.length;
        carx.style.backgroundImage = `url(${imejs[imgIndex]})`;
        carx.dataset.index = index;

        suli.appendChild(carx);
    }
    function updateCards(){
        const carxs = document.querySelectorAll('.carx');

        carxs.forEach((carx) => {
            const cardIndex = parseInt(carx.dataset.index);
            const diff = cardIndex - activeIndex;
            const zPos = -diff * CARD_GAP;
            let opacity = diff < 0 ? 0 : 1 - (diff * 0.15);
            const scale = diff < 0 ? 1.2 : 1;

            gsap.to(carx, {
                z: zPos,
                y: diff < 0 ? -100 : 0,
                opacity: opacity,
                scale: scale,
                duration: 0.8,
                ease: "power2.out"
            });
        });
    }
    function animateActiveCardDrag(){
        const activeCard = document.querySelector(`.carx[data-index="${activeIndex}"]`);
        if(!activeCard) return;
        let progness = scrollAcumulator / SCROLL_THRESHOLD;
        
        if(progness > 1) progness = 1;
        if(progness < -1) progness = -1;

        gsap.to(activeCard, {
            rotationX: progness * 5,
            duration: 0.1,
            ease: "none"
        });
    }

    window.addEventListener('wheel', (e) => {
        if(isAnimating) return;
        scrollAcumulator += e.deltaY;
        animateActiveCardDrag();

        if(scrollAcumulator > SCROLL_THRESHOLD){
            isAnimating = true;

            createCard(activeIndex + 5);
            activeIndex++;
            updateCards(1);
            const oldCard = document.querySelector(`.carx[data-index="${activeIndex - 2}"]`);

            if(oldCard){
                setTimeout(() => oldCard.remove(), 800);
            } 
            scrollAcumulator = 0;
        }
        else if(scrollAcumulator < -SCROLL_THRESHOLD){
            if (activeIndex > 0){
                isAnimating = true;
                activeIndex--;
                updateCards();
                scrollAcumulator = 0;
            }
            else {
                scrollAcumulator = 0;
                const firstCard = document.querySelector(`.carx[data - index="0"]`);
                if(firstCard) gsap.to(firstCard, {
                    y: 0,
                    rotationX: 0,
                    duration: 0.3
                });
            }
        
        }
        if (isAnimating){
            setTimeout(() => {
                isAnimating = false;
            }, 800);
        } else{
            clearTimeOut(window.scrollResetTimer);

            window.scrollResetTimer = setTimeout(() => {
                if(!isAnimating && Math.abs(scrollAcumulator) < SCROLL_THRESHOLD) {
                    scrollAcumulator = 0;
                    updateCards();
                }
            }, 200);

        }
    });
    init();
});
document.addEventListener('DOMContentLoaded', function() {
    gsap.registerPlugin(ScrollTrigger);
    gsap.fromTo(".rl", {
            y: "160%"
        },
        {
        y: 0,
        duration: 0.95,
        ease: "back.out(1.7)",
        stagger: 0.7,
        scrollTrigger: {
            trigger: ".wrl",
            start: "top 80%",
            scrub: true,
        }
    });
    gsap.fromTo(".lr", {
            y: "160%"
        },
        {
        y: 0,
        duration: 0.95,
        ease: "back.out(1.7)",
        stagger: 0.7,
        scrollTrigger: {
            trigger: ".krl",
            start: "top 80%",
            scrub: true,
        }
    });
    gsap.fromTo(".prl", {
            y: "160%"
        },
        {
        y: 0,
        duration: 0.95,
        ease: "power3.out",
        scrollTrigger: {
            trigger: ".qrl",
            start: "top bottom",
            end: "top center",
            scrub: true,
        }
    });
    gsap.fromTo(".zrl", {
            y: "-150%"
        },
        {
        y: 0,
        duration: 0.95,
        ease: "power3.out",
        scrollTrigger: {
            trigger: ".drl",
            start: "top bottom",
            end: "top center",
            scrub: true,
        }
    });
    
    const meg1 = document.querySelector(".prl");
    const meg2 = document.querySelector(".zrl");

    meg1.addEventListener("click", ()=> {
        const curnt1 = meg1.src;
        meg1.src=meg1.dataset.alt;
        meg1.dataset.alt = curnt1;
    });

    meg2.addEventListener("click", ()=> {
        const curnt2 = meg2.src;
        meg2.src=meg2.dataset.alt;
        meg2.dataset.alt = curnt2;
    })

    gsap.fromTo(".dol", {
            y: "160%"
        },
        {
        y: 0,
        duration: 0.95,
        ease: "back.out(1.7)",
        stagger: 0.7,
        scrollTrigger: {
            trigger: ".jol",
            start: "top 80%",
            scrub: true,
        }
    });

    const lenis = new Lenis();
    lenis.on("scroll", ScrollTrigger.update);
    gsap.ticker.add((time) => {
        lenis.raf(time * 1000);
    });
    gsap.ticker.lagSmoothing(0);

    const path = document.getElementById("path-se");
    const pathLength = path.getTotalLength();

    path.style.strokeDasharray = pathLength;
    path.style.strokeDashoffset = -pathLength;

    gsap.to(path, {
        strokeDashoffset: 0,
        ease: "none",
        scrollTrigger: {
            trigger: ".shot",
            start: "top top",
            end: "bottom bottom",
            scrub: true
        }
    });
    

    
})


