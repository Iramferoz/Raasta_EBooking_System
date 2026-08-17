<?php
$pageTitle = 'Raasta — Flight Booking';
?>

<style>

/* =========================
   FLIGHT PAGE
========================= */

.flight-hero {
    background: linear-gradient(135deg, #0b4d3b, #176d56);
    color: white;
    padding: 80px 0 120px;
}

.flight-hero-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 50px;
    align-items: center;
}

.flight-hero h1 {
    font-size: 48px;
    line-height: 1.1;
    margin: 15px 0;
}

.flight-hero p {
    font-size: 17px;
    line-height: 1.7;
    max-width: 600px;
}

.flight-hero-image img {
    width: 100%;
    max-height: 380px;
    object-fit: cover;
    border-radius: 22px;
}


/* =========================
   FLIGHT SEARCH
========================= */

.flight-search {
    margin-top: -65px;
    position: relative;
    z-index: 10;
}

.flight-search-box {
    background: white;
    border-radius: 18px;
    padding: 25px;
    box-shadow: 0 15px 45px rgba(0,0,0,.15);
}

.flight-tabs {
    display: flex;
    gap: 10px;
    margin-bottom: 20px;
}

.flight-tab {
    border: none;
    background: #edf5f1;
    padding: 10px 20px;
    border-radius: 25px;
    cursor: pointer;
}

.flight-tab.active {
    background: #145c49;
    color: white;
}

.flight-form {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr 1fr auto;
    gap: 12px;
}

.flight-field {
    border: 1px solid #ddd;
    border-radius: 10px;
    padding: 11px 14px;
}

.flight-field label {
    display: block;
    font-size: 12px;
    color: #777;
    margin-bottom: 5px;
}

.flight-field input,
.flight-field select {
    width: 100%;
    border: none;
    outline: none;
    background: transparent;
}

.flight-search-btn {
    border: none;
    background: #145c49;
    color: white;
    border-radius: 10px;
    padding: 0 22px;
    cursor: pointer;
    font-weight: 600;
}


/* =========================
   OFFERS
========================= */

.flight-offers {
    display: grid;
    grid-template-columns: repeat(3,1fr);
    gap: 22px;
}

.flight-offer {
    min-height: 190px;
    padding: 28px;
    border-radius: 18px;
    background: #145c49;
    color: white;
}

.flight-offer h3 {
    margin-bottom: 10px;
}

.flight-offer p {
    opacity: .9;
}

.flight-offer button {
    margin-top: 15px;
    padding: 9px 18px;
    border: none;
    border-radius: 7px;
    cursor: pointer;
}


/* =========================
   POPULAR ROUTES
========================= */

.flight-routes {
    display: grid;
    grid-template-columns: repeat(4,1fr);
    gap: 15px;
}

.flight-route {
    padding: 20px;
    background: white;
    border: 1px solid #e3e3e3;
    border-radius: 12px;
}

.flight-route span {
    display: block;
    color: #777;
    font-size: 13px;
    margin-top: 5px;
}


/* =========================
   HOW IT WORKS
========================= */

.flight-steps {
    display: grid;
    grid-template-columns: repeat(3,1fr);
    gap: 25px;
}

.flight-step {
    text-align: center;
    padding: 25px;
}

.flight-step-number {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: #145c49;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: auto auto 18px;
    font-weight: bold;
}


/* =========================
   BENEFITS
========================= */

.flight-benefits {
    display: grid;
    grid-template-columns: repeat(4,1fr);
    gap: 20px;
}

.flight-benefit {
    background: #f4f8f6;
    padding: 25px;
    border-radius: 15px;
}

.flight-benefit h3 {
    margin: 12px 0 8px;
}


/* =========================
   RESPONSIVE
========================= */

@media(max-width: 900px) {

    .flight-hero-grid {
        grid-template-columns: 1fr;
    }

    .flight-form {
        grid-template-columns: 1fr 1fr;
    }

    .flight-offers,
    .flight-benefits {
        grid-template-columns: 1fr 1fr;
    }

    .flight-routes {
        grid-template-columns: 1fr 1fr;
    }

}

@media(max-width:600px) {

    .flight-hero h1 {
        font-size: 35px;
    }

    .flight-form,
    .flight-offers,
    .flight-benefits,
    .flight-routes,
    .flight-steps {
        grid-template-columns: 1fr;
    }

}

</style>


<!-- =========================
     FEATURED OFFERS
========================= -->

<section class="section">

    <div class="container">

        <div class="section-head">

            <span class="section-tag">
                Flight deals
            </span>

            <h2>
                Featured Flight Offers
            </h2>

            <p>
                Explore popular routes and
                available flight options.
            </p>

        </div>


        <div class="flight-offers">

            <div class="flight-offer">

                <h3>
                    Islamabad → Karachi
                </h3>

                <p>
                    Find convenient domestic
                    flights between Islamabad
                    and Karachi.
                </p>

                <button>
                    View Flights
                </button>

            </div>


            <div class="flight-offer">

                <h3>
                    Lahore → Dubai
                </h3>

                <p>
                    Explore international
                    travel options.
                </p>

                <button>
                    View Flights
                </button>

            </div>


            <div class="flight-offer">

                <h3>
                    Karachi → Istanbul
                </h3>

                <p>
                    Plan your next international
                    journey.
                </p>

                <button>
                    View Flights
                </button>

            </div>

        </div>

    </div>

</section>


<!-- =========================
     POPULAR ROUTES
========================= -->

<section
    class="section"
    style="background:#f5f8f6">

    <div class="container">

        <div class="section-head">

            <span class="section-tag">
                Popular routes
            </span>

            <h2>
                Popular Flight Routes
            </h2>

        </div>


        <div class="flight-routes">

            <div class="flight-route">
                Islamabad → Karachi
                <span>Domestic</span>
            </div>

            <div class="flight-route">
                Lahore → Karachi
                <span>Domestic</span>
            </div>

            <div class="flight-route">
                Karachi → Islamabad
                <span>Domestic</span>
            </div>

            <div class="flight-route">
                Islamabad → Lahore
                <span>Domestic</span>
            </div>

            <div class="flight-route">
                Karachi → Dubai
                <span>International</span>
            </div>

            <div class="flight-route">
                Lahore → Dubai
                <span>International</span>
            </div>

            <div class="flight-route">
                Islamabad → Istanbul
                <span>International</span>
            </div>

            <div class="flight-route">
                Lahore → Muscat
                <span>International</span>
            </div>

        </div>

    </div>

</section>


<!-- =========================
     HOW IT WORKS
========================= -->

<section class="section">

    <div class="container">

        <div class="section-head">

            <span class="section-tag">
                Simple booking
            </span>

            <h2>
                Book your flight in 3 steps
            </h2>

        </div>


        <div class="flight-steps">

            <div class="flight-step">

                <div class="flight-step-number">
                    01
                </div>

                <h3>
                    Search
                </h3>

                <p>
                    Enter your destination
                    and travel date.
                </p>

            </div>


            <div class="flight-step">

                <div class="flight-step-number">
                    02
                </div>

                <h3>
                    Select
                </h3>

                <p>
                    Compare flights and
                    choose your preferred option.
                </p>

            </div>


            <div class="flight-step">

                <div class="flight-step-number">
                    03
                </div>

                <h3>
                    Book
                </h3>

                <p>
                    Complete your booking
                    and receive your ticket.
                </p>

            </div>

        </div>

    </div>

</section>


<!-- =========================
     WHY RAASTA
========================= -->

<section
    class="section"
    style="background:#f5f8f6">

    <div class="container">

        <div class="section-head">

            <span class="section-tag">
                Why Raasta
            </span>

            <h2>
                Travel with confidence
            </h2>

        </div>


        <div class="flight-benefits">

            <div class="flight-benefit">

                <h3>
                    🔒 Secure
                </h3>

                <p>
                    Safe and reliable booking
                    experience.
                </p>

            </div>


            <div class="flight-benefit">

                <h3>
                    💰 Competitive
                </h3>

                <p>
                    Compare available fares
                    before booking.
                </p>

            </div>


            <div class="flight-benefit">

                <h3>
                    ✈️ Multiple Options
                </h3>

                <p>
                    Explore different flight
                    options in one place.
                </p>

            </div>


            <div class="flight-benefit">

                <h3>
                    📱 Digital
                </h3>

                <p>
                    Receive your booking
                    confirmation digitally.
                </p>

            </div>

        </div>

    </div>

</section>


<script>

document.addEventListener("DOMContentLoaded", function () {

    const flightDate =
        document.getElementById("flightDate");

    if (flightDate) {

        const today = new Date();

        const year =
            today.getFullYear();

        const month =
            String(today.getMonth() + 1)
            .padStart(2, "0");

        const day =
            String(today.getDate())
            .padStart(2, "0");

        flightDate.min =
            `${year}-${month}-${day}`;

    }


    const form =
        document.getElementById("flightSearchForm");

    if (form) {

        form.addEventListener("submit", function(e) {

            e.preventDefault();

            alert(
                "Flight search will be connected to the booking system."
            );

        });

    }

});

</script>
