let prevButton = document.getElementById('prev')
let nextButton = document.getElementById('next')
// o querySelector ele pega o primeiro elemento q bater com o seletor
let container = document.querySelector('.container')
// o querySelector ele pega todos elemento q bater com o seletor
let items = container.querySelectorAll('.list .item')
let indicator = document.querySelector('.indicators')
let dots = indicator.querySelectorAll('ul li')
let list = container.querySelector('.list')

let active = 0
let firstPosition = 0
//items.length - 1 = quantidade de itens é -1
let lastPosition = items.length - 1

function setSlider() {
    let itemOld = container.querySelector('.list .item.active')
    itemOld.classList.remove('active')

    //aq é a msm coisa so que como eu ja fiz o sistema em cima ele n 
    //vai precisar de outro eu reutilizo pra mudar os trassos e os numeros
    let dotsOld = indicator.querySelector('ul li.active')
    dotsOld.classList.remove('active')
    dots[active].classList.add('active')

    indicator.querySelector('.number').innerHTML = '0' + (active + 1)
}

//() => {}: é uma função arrow, ou seja, o que deve acontecer 
// quando o clique rolar
nextButton.onclick = () => {
    list.style.setProperty('--calculation', 1)
    //se o numero passar do numero de slides ele volta pro primeiro
    active = active + 1 > lastPosition ? 0 : active + 1
    setSlider()
    items[active].classList.add('active')
}

prevButton.onclick = () => {
    list.style.setProperty('--calculation', -1)
    //se o numero passar do numero de slides ele volta pro primeiro
    active = active - 1 < firstPosition ? lastPosition : active - 1
    setSlider()
    items[active].classList.add('active')
}
