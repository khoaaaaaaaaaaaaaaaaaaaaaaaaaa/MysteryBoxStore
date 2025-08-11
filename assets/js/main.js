// assets/js/main.js

// SweetAlert confirm delete (optional for cart)
function confirmRemove(url) {
    Swal.fire({
        title: 'Are you sure?',
        text: 'This product will be removed from your cart.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#aaa',
        confirmButtonText: 'Yes, remove it'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = url;
        }
    });
}

// Scroll to top button
window.addEventListener("scroll", () => {
    const toTop = document.querySelector("#backToTop");
    if (window.scrollY > 500) {
        toTop.classList.add("show");
    } else {
        toTop.classList.remove("show");
    }
});
