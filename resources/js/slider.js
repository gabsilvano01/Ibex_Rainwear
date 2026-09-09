document.querySelectorAll(".slider-wrapper").forEach(wrapper => {

    const slider = wrapper.querySelector(".product-slider");
    const next = wrapper.querySelector(".slider-arrow.right");
    const prev = wrapper.querySelector(".slider-arrow.left");

    next.addEventListener("click", () => {
        slider.scrollBy({
            left: 320,
            behavior: "smooth"
        });
    });

    prev.addEventListener("click", () => {
        slider.scrollBy({
            left: -320,
            behavior: "smooth"
        });
    });

});