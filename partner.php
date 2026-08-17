<?php
$pageTitle = 'Raasta — Become a Partner';
include 'includes/header.php';
?>

<style>

.partner-hero {
    background: linear-gradient(135deg, #0b4d3b, #176d56);
    color: white;
    padding: 85px 0;
    text-align: center;
}

.partner-hero h1 {
    font-size: 48px;
    margin: 15px 0;
}

.partner-hero p {
    max-width: 650px;
    margin: auto;
    line-height: 1.7;
}

.partner-layout {
    display: grid;
    grid-template-columns: .9fr 1.1fr;
    gap: 60px;
    align-items: start;
}

.partner-info h2 {
    font-size: 35px;
    margin: 15px 0;
}

.partner-info > p {
    color: #666;
    line-height: 1.7;
}

.partner-benefit {
    display: flex;
    gap: 15px;
    margin-top: 28px;
}

.partner-icon {
    min-width: 48px;
    height: 48px;
    border-radius: 12px;
    background: #e8f3ef;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
}

.partner-benefit h3 {
    margin: 0 0 5px;
}

.partner-benefit p {
    margin: 0;
    color: #777;
}

.partner-form-box {
    background: white;
    padding: 35px;
    border-radius: 20px;
    box-shadow: 0 15px 50px rgba(0,0,0,.10);
    border: 1px solid #eee;
}

.partner-form {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 18px;
}

.partner-field {
    display: flex;
    flex-direction: column;
    gap: 7px;
}

.partner-field.full {
    grid-column: 1 / -1;
}

.partner-field label {
    font-weight: 600;
    font-size: 14px;
}

.partner-field input,
.partner-field select,
.partner-field textarea {
    width: 100%;
    box-sizing: border-box;
    border: 1px solid #ddd;
    border-radius: 9px;
    padding: 13px;
    outline: none;
    font-family: inherit;
}

.partner-field textarea {
    min-height: 120px;
    resize: vertical;
}

.partner-submit {
    grid-column: 1 / -1;
    border: none;
    background: #145c49;
    color: white;
    padding: 15px;
    border-radius: 10px;
    font-weight: 600;
    cursor: pointer;
}

.partner-categories {
    display: grid;
    grid-template-columns: repeat(4,1fr);
    gap: 20px;
}

.partner-category {
    background: white;
    border: 1px solid #e5e5e5;
    border-radius: 15px;
    padding: 30px;
    text-align: center;
}

.partner-category-icon {
    font-size: 35px;
    margin-bottom: 12px;
}

@media(max-width:900px) {

    .partner-layout {
        grid-template-columns: 1fr;
    }

    .partner-categories {
        grid-template-columns: 1fr 1fr;
    }

}

@media(max-width:600px) {

    .partner-hero h1 {
        font-size: 35px;
    }

    .partner-form {
        grid-template-columns: 1fr;
    }

    .partner-field.full,
    .partner-submit {
        grid-column: auto;
    }

    .partner-categories {
        grid-template-columns: 1fr;
    }

}

</style>


<!-- HERO -->

<section class="partner-hero">

    <div class="container">

        <span class="eyebrow">
            Grow with Raasta
        </span>

        <h1>
            Become a Raasta Partner
        </h1>

        <p>
            Join our growing travel network and
            connect your transportation business
            with more customers.
        </p>

    </div>

</section>


<!-- PARTNER FORM -->

<section class="section">

    <div class="container">

        <div class="partner-layout">


            <!-- LEFT -->

            <div class="partner-info">

                <span class="section-tag">
                    Partner with us
                </span>

                <h2>
                    Grow your business with Raasta
                </h2>

                <p>
                    Whether you operate buses, rent cars,
                    provide travel services or operate
                    another transportation business,
                    Raasta can help you reach more
                    customers online.
                </p>


                <div class="partner-benefit">

                    <div class="partner-icon">
                        👥
                    </div>

                    <div>

                        <h3>
                            Reach More Customers
                        </h3>

                        <p>
                            Connect your business
                            with travelers.
                        </p>

                    </div>

                </div>


                <div class="partner-benefit">

                    <div class="partner-icon">
                        📊
                    </div>

                    <div>

                        <h3>
                            Grow Your Business
                        </h3>

                        <p>
                            Expand your digital
                            customer base.
                        </p>

                    </div>

                </div>


                <div class="partner-benefit">

                    <div class="partner-icon">
                        📱
                    </div>

                    <div>

                        <h3>
                            Digital Bookings
                        </h3>

                        <p>
                            Receive bookings through
                            the Raasta platform.
                        </p>

                    </div>

                </div>


                <div class="partner-benefit">

                    <div class="partner-icon">
                        🛡️
                    </div>

                    <div>

                        <h3>
                            Trusted Network
                        </h3>

                        <p>
                            Become part of the
                            Raasta partner network.
                        </p>

                    </div>

                </div>

            </div>


            <!-- FORM -->

            <div class="partner-form-box">

                <h2>
                    Register Your Business
                </h2>

                <form
                    class="partner-form"
                    id="partnerForm"
                    method="post"
                    action="#"
                >

                    <div class="partner-field">

                        <label>
                            Full Name *
                        </label>

                        <input
                            type="text"
                            name="full_name"
                            placeholder="Your full name"
                            required>

                    </div>


                    <div class="partner-field">

                        <label>
                            Business Name *
                        </label>

                        <input
                            type="text"
                            name="business_name"
                            placeholder="Your business name"
                            required>

                    </div>


                    <div class="partner-field">

                        <label>
                            Email *
                        </label>

                        <input
                            type="email"
                            name="email"
                            placeholder="you@example.com"
                            required>

                    </div>


                    <div class="partner-field">

                        <label>
                            Phone *
                        </label>

                        <input
                            type="tel"
                            name="phone"
                            placeholder="+92 300 1234567"
                            required>

                    </div>


                    <div class="partner-field">

                        <label>
                            City *
                        </label>

                        <select name="city" required>

                            <option value="">
                                Select City
                            </option>

                            <option>Islamabad</option>
                            <option>Rawalpindi</option>
                            <option>Lahore</option>
                            <option>Karachi</option>
                            <option>Peshawar</option>
                            <option>Multan</option>
                            <option>Quetta</option>
                            <option>Gilgit</option>

                        </select>

                    </div>


                    <div class="partner-field">

                        <label>
                            Business Category *
                        </label>

                        <select
                            name="category"
                            required>

                            <option value="">
                                Select Category
                            </option>

                            <option>
                                Bus Operator
                            </option>

                            <option>
                                Car Rental
                            </option>

                            <option>
                                Travel Agency
                            </option>

                            <option>
                                Tour Operator
                            </option>

                            <option>
                                Hotel
                            </option>

                            <option>
                                Other
                            </option>

                        </select>

                    </div>


                    <div class="partner-field full">

                        <label>
                            Business Description *
                        </label>

                        <textarea
                            name="description"
                            placeholder="Tell us about your business, routes, fleet or services..."
                            required></textarea>

                    </div>


                    <div class="partner-field full">

                        <label>
                            Website / Social Media
                        </label>

                        <input
                            type="url"
                            name="website"
                            placeholder="https://example.com">

                    </div>


                    <button
                        type="submit"
                        class="partner-submit">

                        Submit Partnership Request

                    </button>

                </form>

            </div>

        </div>

    </div>

</section>


<!-- PARTNER TYPES -->

<section
    class="section"
    style="background:#f5f8f6">

    <div class="container">

        <div class="section-head">

            <span class="section-tag">
                Who can partner?
            </span>

            <h2>
                Join the Raasta Network
            </h2>

        </div>


        <div class="partner-categories">


            <div class="partner-category">

                <div class="partner-category-icon">
                    🚌
                </div>

                <h3>
                    Bus Operators
                </h3>

                <p>
                    List routes and sell
                    seats online.
                </p>

            </div>


            <div class="partner-category">

                <div class="partner-category-icon">
                    🚗
                </div>

                <h3>
                    Car Rental
                </h3>

                <p>
                    Offer city and
                    intercity rides.
                </p>

            </div>


            <div class="partner-category">

                <div class="partner-category-icon">
                    ✈️
                </div>

                <h3>
                    Travel Agencies
                </h3>

                <p>
                    Connect your travel
                    services with customers.
                </p>

            </div>


            <div class="partner-category">

                <div class="partner-category-icon">
                    🏨
                </div>

                <h3>
                    Hotels
                </h3>

                <p>
                    Reach travelers
                    using Raasta.
                </p>

            </div>


        </div>

    </div>

</section>


<script>

document.addEventListener("DOMContentLoaded", function () {

    const form =
        document.getElementById("partnerForm");

    if (form) {

        form.addEventListener("submit", function(e) {

            e.preventDefault();

            alert(
                "Your partnership request has been submitted."
            );

        });

    }

});

</script>


<?php include 'includes/footer.php'; ?>