<?php include 'includes/header.php'; ?>

<div class="container text-white my-5">
    <h2 class="text-center mb-4">Contact Us</h2>

    <div class="row">
        <!-- Contact Form -->
        <div class="col-md-6">
            <form id="contactForm">
                <div class="mb-3">
                    <label for="name" class="form-label">Full Name</label>
                    <input type="text" class="form-control" id="name" placeholder="Your name" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email address</label>
                    <input type="email" class="form-control" id="email" placeholder="your@email.com" required>
                </div>
                <div class="mb-3">
                    <label for="message" class="form-label">Your Message</label>
                    <textarea class="form-control" id="message" rows="4" placeholder="Type your message here..." required></textarea>
                </div>
                <button type="submit" class="btn btn-outline-light w-100">Send Message</button>
            </form>
        </div>

        <!-- Google Map -->
        <div class="col-md-6 mt-4 mt-md-0">
            <div class="ratio ratio-4x3 shadow rounded">
                <iframe 
                    <iframe 
    src="https://www.google.com/maps?q=Tri+Ton,+An+Giang,+Vietnam&output=embed"
    width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy">
</iframe>

                    allowfullscreen
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
            <p class="mt-3 text-center small text-secondary">Our store is located in Tri Tôn, An Giang, Vietnam</p>
        </div>
    </div>
</div>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.getElementById('contactForm').addEventListener('submit', function (e) {
    e.preventDefault();

    let name = document.getElementById('name').value.trim();
    let email = document.getElementById('email').value.trim();
    let message = document.getElementById('message').value.trim();

    if (!name || !email || !message) {
        Swal.fire({
            icon: 'warning',
            title: 'Missing fields',
            text: 'Please complete all the fields.'
        });
        return;
    }

    Swal.fire({
        icon: 'success',
        title: 'Message sent!',
        text: 'Thank you for contacting us. We will get back to you shortly.'
    });

    document.getElementById('contactForm').reset();
});
</script>

<?php include 'includes/footer.php'; ?>
