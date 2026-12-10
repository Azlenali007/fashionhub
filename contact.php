<?php
$page_title = "Contact Us - FashionHub";
require_once 'config/database.php';
require_once 'includes/functions.php';
include 'includes/header.php';
include 'includes/navbar.php';
?>
<div class="max-w-4xl mx-auto px-4 py-12">
    <h1 class="text-3xl font-extrabold text-gray-900 mb-6">Contact Us</h1>
    <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 grid grid-cols-1 md:grid-cols-2 gap-8">
        <div>
            <h3 class="font-bold text-lg mb-2">Get in Touch</h3>
            <p class="text-gray-600 text-sm mb-6">Have questions about your order? Reach out to our support team.</p>
            <div class="space-y-3 text-sm text-gray-700">
                <p><strong>Email:</strong> support@fashionhub.com</p>
                <p><strong>Phone:</strong> +91 98765 43210</p>
                <p><strong>Address:</strong> New Delhi, India</p>
            </div>
        </div>
        <form onsubmit="event.preventDefault(); Swal.fire('Success', 'Message sent successfully!', 'success');" class="space-y-4">
            <input type="text" placeholder="Your Name" required class="w-full px-4 py-3 border rounded-xl outline-none">
            <input type="email" placeholder="Your Email" required class="w-full px-4 py-3 border rounded-xl outline-none">
            <textarea placeholder="Your Message" rows="4" required class="w-full px-4 py-3 border rounded-xl outline-none"></textarea>
            <button type="submit" class="w-full bg-purple-600 text-white font-semibold py-3 rounded-xl">Send Message</button>
        </form>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
