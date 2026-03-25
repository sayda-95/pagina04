function border(){
    let x = Math.floor(Math.random() * 156) + 100;
    let y = Math.floor(Math.random() * 156) + 100;
    let z = Math.floor(Math.random() * 156) + 100;

    let x2 = Math.floor(Math.random() * 156) + 100;
    let y2 = Math.floor(Math.random() * 156) + 100;
    let z2 = Math.floor(Math.random() * 156) + 100;

    let color1 = `rgb(${x},${y},${z})`;
    let color2 = `rgb(${x2},${y2},${z2})`;

    let principal = document.getElementById("principal");

    // Borde degradado
    principal.style.border = "4px solid";
    principal.style.borderImage = `linear-gradient(90deg, ${color1}, ${color2}) 1`;

    // Efecto neón
    principal.style.boxShadow = `0 0 20px ${color1}, 0 0 40px ${color2}`;

    setTimeout(border, 1500);
}

border();