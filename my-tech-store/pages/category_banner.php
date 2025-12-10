<div class="categorybanner">
    <div id="overlay" style="display: none;"></div>
    <aside id="danh-muc" class="categorybanner__sidebar-category">
        <ul>
            <li data-category="1"><i class="fa-solid fa-mobile-screen"></i><span>Điện thoại, Tablet</span></li>
            <li data-category="2"><i class="fa-solid fa-laptop"></i><span>Laptop</span></li>
            <li data-category="3"><i class="fa-solid fa-keyboard"></i><span>Phụ kiện</span></li>
        </ul>
    </aside>   
    <section class="categorybanner__bannerbig">
        <div class="slider">
            <div class="slider__wrapper">
                <div class="slider__item active">
                    <img src="uploads/banner/banner1.jpg" alt="Banner 1">
                </div>
                <div class="slider__item">
                    <img src="uploads/banner/banner2.webp" alt="Banner 2">
                </div>
                <div class="slider__item">
                    <img src="uploads/banner/banner3.webp" alt="Banner 3">
                </div>
                <div class="slider__item">
                    <img src="uploads/banner/banner4.webp" alt="Banner 4">
                </div>
                <div class="slider__item">
                    <img src="uploads/banner/banner5.webp" alt="Banner 5">
                </div>
            </div>

            <!-- Nút điều hướng trái/phải -->
            <button class="slider__prev">&lt;</button>
            <button class="slider__next">&gt;</button>

            <!-- Thanh điều hướng tab -->
            <div class="slider__dots">
                <span class="dot active" data-index="0"></span>
                <span class="dot" data-index="1"></span>
                <span class="dot" data-index="2"></span>
                <span class="dot" data-index="3"></span>
                <span class="dot" data-index="4"></span>
            </div>
        </div>
        <div  class="slider__tabs">
            <div class="tab active" data-index="0">
                <strong>IPHONE 16 PRO MAX</strong><br><span>Lên đời ngay</span>
            </div>
            <div class="tab" data-index="1">
                <strong>GALAXY S25 ULTRA</strong><br><span>Giá tốt chốt ngay</span>
            </div>
            <div class="tab" data-index="2">
                <strong>POCO X7 PRO</strong><br><span>Chỉ có tại CPS</span>
            </div>
            <div class="tab" data-index="3">
                <strong>MACBOOK AIR M4</strong><br><span>Lên đời nhận AirPods4</span>
            </div>
            <div class="tab" data-index="4">
                <strong>VIVO V50 LITE</strong><br><span>Giá chỉ 10.69 triệu</span>
            </div>
        </div>
    </section>
    <section class="categorybanner__bannersmall">
        <div class="bannersmall__item">
            <img src="uploads/banner/bannersmall1.webp" alt="Banner nhỏ 1">
        </div>
        <div class="bannersmall__item">
            <img src="uploads/banner/bannersmall2.webp" alt="Banner nhỏ 2">
        </div>
        <div class="bannersmall__item">
            <img src="uploads/banner/bannersmall3.webp" alt="Banner nhỏ 3">
        </div>
    </section>

</div>
<section id="productscart"></section>
<script>
    const items = document.querySelectorAll('.slider__item');
const dots = document.querySelectorAll('.dot');
const prevBtn = document.querySelector('.slider__prev');
const nextBtn = document.querySelector('.slider__next');
const wrapper = document.querySelector('.slider__wrapper');
const tabs = document.querySelectorAll('.slider__tabs .tab');

let index = 0;
let autoSlideInterval = setInterval(nextSlide, 5000);

function updateSlider() {
    wrapper.style.transform = `translateX(-${index * 100}%)`;

    dots.forEach(dot => dot.classList.remove('active'));
    if (dots[index]) dots[index].classList.add('active');

    tabs.forEach(tab => tab.classList.remove('active'));
    if (tabs[index]) tabs[index].classList.add('active');
}

function resetAutoSlide() {
    clearInterval(autoSlideInterval);
    autoSlideInterval = setInterval(nextSlide, 5000);
}

function nextSlide() {
    index = (index + 1) % items.length;
    updateSlider();
}

function prevSlide() {
    index = (index - 1 + items.length) % items.length;
    updateSlider();
}

dots.forEach(dot => {
    dot.addEventListener('click', () => {
        index = parseInt(dot.dataset.index);
        updateSlider();
        resetAutoSlide();
    });
});

tabs.forEach(tab => {
    tab.addEventListener('click', () => {
        index = parseInt(tab.dataset.index);
        updateSlider();
        resetAutoSlide();
    });
});

nextBtn.addEventListener('click', () => {
    nextSlide();
    resetAutoSlide();
});

prevBtn.addEventListener('click', () => {
    prevSlide();
    resetAutoSlide();
});
// điều hướng phần doanh mục
document.querySelectorAll('.categorybanner__sidebar-category li').forEach(li => {
    li.addEventListener('click', function() {
        const catId = this.getAttribute('data-category');
        // Gửi AJAX lấy sản phẩm theo category_id
        fetch('pages/product.php?category_id=' + catId)
            .then(res => res.text())
            .then(html => {
                document.getElementById('productscart').innerHTML = html;
            });
    });
});
</script>

