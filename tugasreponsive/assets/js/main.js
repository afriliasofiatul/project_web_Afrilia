/*=============== SHOW MENU ===============*/
const navMenu = document.getElementById('nav-menu'),
      navToggle = document.getElementById('nav-toggle'),
      navClose = document.getElementById('nav-close')

/* Menu show */
if(navToggle){
    navToggle.addEventListener('click', () =>{
        navMenu.classList.add('show-menu')
    })
}

/* Menu hidden */
if(navClose){
    navClose.addEventListener('click', () =>{
        navMenu.classList.remove('show-menu')
    })
}

/*=============== REMOVE MENU MOBILE ===============*/
const navLink = document.querySelectorAll('.nav__link')

const linkAction = () =>{
    const navMenu = document.getElementById('nav-menu')
    // When we click on each nav__link, we remove the show-menu class
    navMenu.classList.remove('show-menu')
}
navLink.forEach(n => n.addEventListener('click', linkAction))

/*=============== ADD SHADOW HEADER ===============*/
const shadowHeader = () =>{
    const header = document.getElementById('header')
    // Add a class if the bottom offset is greater than 50 of the viewport
    this.scrollY >= 50 ? header.classList.add('shadow-header') 
                       : header.classList.remove('shadow-header')
}
window.addEventListener('scroll', shadowHeader)

/*=============== SWIPER POPULAR ===============*/

const swiperPopular = new Swiper('.popular__swiper', {
  loop: true,
  grabCursor: true,
  spaceBetween:32,
  slidesPerView: 'auto',
  centeredSlides: 'auto',

  breakpoints:{
    1150:{
        spaceBetween:80,
    }
  }
})
/*=============== SHOW SCROLL UP ===============*/ 
const scrollUp = () =>{
	const scrollUp = document.getElementById('scroll-up')
    // When the scroll is higher than 350 viewport height, add the show-scroll class to the a tag with the scrollup class
	this.scrollY >= 350 ? scrollUp.classList.add('show-scroll')
						: scrollUp.classList.remove('show-scroll')
}
window.addEventListener('scroll', scrollUp)

/*=============== SCROLL SECTIONS ACTIVE LINK ===============*/
const sections = document.querySelectorAll('section[id]')
    
const scrollActive = () =>{
  	const scrollDown = window.scrollY

	sections.forEach(current =>{
		const sectionHeight = current.offsetHeight,
			  sectionTop = current.offsetTop - 58,
			  sectionId = current.getAttribute('id'),
			  sectionsClass = document.querySelector('.nav__menu a[href*=' + sectionId + ']')

		if(scrollDown > sectionTop && scrollDown <= sectionTop + sectionHeight){
			sectionsClass.classList.add('active-link')
		}else{
			sectionsClass.classList.remove('active-link')
		}                                                    
	})
}
window.addEventListener('scroll', scrollActive)

/*=============== SCROLL REVEAL ANIMATION ===============*/
const sr = ScrollReveal({
    origin: 'top',
    distance: '60px',
    duration: 2000,
    delay: 300,
     // reset: true, // Animations repeat
})

sr.reveal('.popular__swiper, .footer__container, .footer__copy')
sr.reveal('.home__shape', {origin: 'bottom'})
sr.reveal('.home__coffee', {delay:1000, distance: '200px', duration: 1500})
sr.reveal('.home__splash', {delay:1600, scale: 0, duration: 1500})
sr.reveal('.home__bean-1, .home__bean-2', {delay: 2200, scale: 0, duration: 1500, rotate: {z: 180}})
sr.reveal('.home__ice-1, .home__ice-2', {delay: 2600, scale: 0, duration: 1500, rotate: {z: 180}})
sr.reveal('.home__leaf', {delay: 2800, scale: 0, duration: 1500, rotate: {z: 90}})
sr.reveal('.home__title', {delay: 3500})
sr.reveal('.home__data, .home__sticker', {delay: 4000})
sr.reveal('.about__data',{origin: 'left'})
sr.reveal('.about__images',{origin: 'right'})
sr.reveal('.about__coffee',{delay: 1000})
sr.reveal('.about__leaf-1, .about__leaf-2',{delay: 1400, rotate: {z: 90}})
sr.reveal('.products__card, .contact__info',{interval: 100})
sr.reveal('.contact__shape', {delay: 600, scale: 0})
sr.reveal('.contact__delivery', {delay: 1200})

// Tambahkan kode ini setelah semua kode ScrollReveal di atas //
document.addEventListener('DOMContentLoaded', () => {
  const addToCartButtons = document.querySelectorAll('.add-to-cart');
  const cartItemCount = document.querySelector('.cart-icon span');
  const cartItemsList = document.querySelector('.cart-items');
  const cartTotal = document.querySelector('.cart-total');
  const cartIcon = document.querySelector('.cart-icon');
  const sidebar = document.getElementById('sidebar');

  let cartItems = [];
  let totalAmount = 0;

  function updateCartUI() {
    updateCartItemCount(cartItems.length);
    updateCartItemList();
    updateCartTotal();
  }

  function updateCartItemCount(count) {
    cartItemCount.textContent = count;
  }

  function updateCartItemList() {
    cartItemsList.innerHTML = '';
    cartItems.forEach((item, index) => {
      const cartItem = document.createElement('div');
      cartItem.classList.add('cart-item', 'individual-cart-item');
      cartItem.innerHTML = `
        <span>(${item.quantity}x) ${item.name}</span>
        <span class="cart-item-price">
          Rp ${(item.price * item.quantity).toLocaleString('id-ID')}
          <button class="remove-item" data-index="${index}">
            <i class="fa-solid fa-times"></i>
          </button>
        </span>
      `;
      cartItemsList.append(cartItem);
    });

    // Add event listener untuk tombol hapus
    const removeButtons = document.querySelectorAll('.remove-item');
    removeButtons.forEach(button => {
      button.addEventListener('click', () => {
        const index = parseInt(button.dataset.index);
        removeItemFromCart(index);
      });
    });
  }

  function removeItemFromCart(index) {
    const removedItem = cartItems.splice(index, 1)[0];
    totalAmount -= removedItem.price * removedItem.quantity;
    updateCartUI();
  }

  function updateCartTotal() {
    cartTotal.textContent = 'Rp' + totalAmount.toLocaleString('id-ID');
  }

  // Event klik pada tombol tambah produk
  addToCartButtons.forEach(button => {
    button.addEventListener('click', () => {
      const name = button.dataset.name;
      const price = parseFloat(button.dataset.price);
      
      const existingItem = cartItems.find(item => item.name === name);
      if (existingItem) {
        existingItem.quantity++;
      } else {
        cartItems.push({ name, price, quantity: 1 });
      }

      totalAmount += price;
      updateCartUI();
    });
  });

  // Event buka sidebar
  cartIcon.addEventListener('click', () => {
    sidebar.classList.toggle('open');
  });

  // Event tutup sidebar
  const closeButton = document.querySelector('.sidebar-close i');
  closeButton.addEventListener('click', () => {
    sidebar.classList.remove('open');
  });
});  