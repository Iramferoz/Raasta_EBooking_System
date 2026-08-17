<?php
$pageTitle = 'Raasta — Car Booking';
?>

<style>

.car-hero {
    background: linear-gradient(135deg, #0b4d3b, #176d56);
    color: white;
    padding: 80px 0 120px;
}

.car-hero-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 50px;
    align-items: center;
}

.car-hero h1 {
    font-size: 48px;
    margin: 15px 0;
}

.car-hero p {
    line-height: 1.7;
    max-width: 580px;
}

.car-hero img {
    width: 100%;
    height: 360px;
    object-fit: cover;
    border-radius: 22px;
}

.car-search {
    margin-top: -65px;
    position: relative;
    z-index: 5;
}

.car-search-box {
    background: white;
    padding: 25px;
    border-radius: 18px;
    box-shadow: 0 15px 45px rgba(0,0,0,.15);
}

.car-tabs {
    display: flex;
    gap: 10px;
    margin-bottom: 20px;
}

.car-tab {
    border: none;
    background: #edf5f1;
    padding: 10px 20px;
    border-radius: 25px;
    cursor: pointer;
}

.car-tab.active {
    background: #145c49;
    color: white;
}

.car-form {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr 1fr auto;
    gap: 12px;
}

.car-field {
    border: 1px solid #ddd;
    padding: 11px 14px;
    border-radius: 10px;
}

.car-field label {
    display: block;
    font-size: 12px;
    color: #777;
    margin-bottom: 5px;
}

.car-field input,
.car-field select {
    width: 100%;
    border: none;
    outline: none;
    background: transparent;
}

.car-search-btn {
    border: none;
    background: #145c49;
    color: white;
    border-radius: 10px;
    padding: 0 20px;
    cursor: pointer;
}

.car-services {
    display: grid;
    grid-template-columns: repeat(3,1fr);
    gap: 25px;
}

.car-service {
    padding: 30px;
    border: 1px solid #e5e5e5;
    border-radius: 18px;
    background: white;
}

.car-service-icon {
    font-size: 35px;
    margin-bottom: 15px;
}

.car-service h3 {
    margin-bottom: 10px;
}

.car-service ul {
    padding-left: 20px;
    color: #666;
}

.car-service li {
    margin-bottom: 8px;
}

.car-types {
    display: grid;
    grid-template-columns: repeat(4,1fr);
    gap: 20px;
}

.car-type {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0,0,0,.08);
}

.car-type img {
    width: 100%;
    height: 180px;
    object-fit: cover;
}

.car-type-content {
    padding: 18px;
}

@media(max-width:900px) {

    .car-hero-grid {
        grid-template-columns: 1fr;
    }

    .car-form {
        grid-template-columns: 1fr 1fr;
    }

    .car-services,
    .car-types {
        grid-template-columns: 1fr 1fr;
    }

}

@media(max-width:600px) {

    .car-hero h1 {
        font-size: 35px;
    }

    .car-form,
    .car-services,
    .car-types {
        grid-template-columns: 1fr;
    }

}

</style>



<!-- SEARCH -->

<!-- <div class="container car-search">

    <div class="car-search-box">

        <div class="car-tabs">

            <button class="car-tab active">
                City Package
            </button>

            <button class="car-tab">
                City to City
            </button>

            <button class="car-tab">
                Outstation
            </button>

        </div>


        <form id="carSearchForm">

            <div class="car-form">

                <div class="car-field">

                    <label>
                        Pickup
                    </label>

                    <input
                        type="text"
                        placeholder="Islamabad"
                        required>

                </div>


                <div class="car-field">

                    <label>
                        Drop
                    </label>

                    <input
                        type="text"
                        placeholder="Lahore">

                </div>


                <div class="car-field">

                    <label>
                        Date
                    </label>

                    <input
                        type="date"
                        id="carDate"
                        required>

                </div>


                <div class="car-field">

                    <label>
                        Car Type
                    </label>

                    <select>

                        <option>Economy</option>
                        <option>Sedan</option>
                        <option>SUV</option>
                        <option>Luxury</option>

                    </select>

                </div>


                <button
                    type="submit"
                    class="car-search-btn">

                    🔍 Search Cars

                </button>

            </div>

        </form>

    </div>

</div> -->


<!-- SERVICES -->

<section class="section">

    <div class="container">

        <div class="section-head">

            <span class="section-tag">
                Our services
            </span>

            <h2>
                Choose your type of journey
            </h2>

        </div>


        <div class="car-services">


            <div class="car-service">

                <div class="car-service-icon">
                    🚗
                </div>

                <h3>
                    City to City
                </h3>

                <p>
                    Private rides between
                    cities without sharing.
                </p>

                <ul>
                    <li>Private vehicle</li>
                    <li>Direct journey</li>
                    <li>Driver included</li>
                    <li>Transparent pricing</li>
                </ul>

            </div>


            <div class="car-service">

                <div class="car-service-icon">
                    🏙️
                </div>

                <h3>
                    City Package
                </h3>

                <p>
                    Book a car with driver
                    for your city travel.
                </p>

                <ul>
                    <li>Flexible duration</li>
                    <li>Multiple vehicles</li>
                    <li>Professional driver</li>
                    <li>Easy booking</li>
                </ul>

            </div>


            <div class="car-service">

                <div class="car-service-icon">
                    🛣️
                </div>

                <h3>
                    Outstation
                </h3>

                <p>
                    Comfortable long-distance
                    travel for families and groups.
                </p>

                <ul>
                    <li>Long-distance journeys</li>
                    <li>Comfortable vehicles</li>
                    <li>Experienced drivers</li>
                    <li>Flexible routes</li>
                </ul>

            </div>

        </div>

    </div>

</section>


<!-- CAR TYPES -->

<section
    class="section"
    style="background:#f5f8f6">

    <div class="container">

        <div class="section-head">

            <span class="section-tag">
                Our fleet
            </span>

            <h2>
                Choose Your Car
            </h2>

        </div>


        <div class="car-types">


            <div class="car-type">

                <img
                    src="Images/economy-car.jfif"
                    alt="Economy car">

                <div class="car-type-content">

                    <h3>
                        Economy
                    </h3>

                    <p>
                        Affordable everyday travel.
                    </p>

                </div>

            </div>


            <div class="car-type">

                <img
                    src="Images/sadan-car.avif"
                    alt="Sedan">

                <div class="car-type-content">

                    <h3>
                        Sedan
                    </h3>

                    <p>
                        Comfortable family travel.
                    </p>

                </div>

            </div>


            <div class="car-type">

                <img
                    src="Images/Suv.avif"
                    alt="SUV">

                <div class="car-type-content">

                    <h3>
                        SUV
                    </h3>

                    <p>
                        Extra space for groups.
                    </p>

                </div>

            </div>


            <div class="car-type">

                <img
                    src="Images/luxury-car.jfif"
                    alt="Luxury car">

                <div class="car-type-content">

                    <h3>
                        Luxury
                    </h3>

                    <p>
                        Premium travel experience.
                    </p>

                </div>

            </div>


        </div>

    </div>

</section>


<script>

document.addEventListener("DOMContentLoaded", function () {

    const carDate =
        document.getElementById("carDate");

    if (carDate) {

        const today = new Date();

        const year =
            today.getFullYear();

        const month =
            String(today.getMonth() + 1)
            .padStart(2, "0");

        const day =
            String(today.getDate())
            .padStart(2, "0");

        carDate.min =
            `${year}-${month}-${day}`;

    }


    const form =
        document.getElementById("carSearchForm");

    if (form) {

        form.addEventListener("submit", function(e) {

            e.preventDefault();

            alert(
                "Car search will be connected to the booking system."
            );

        });

    }

});

</script>


<?php include 'includes/footer.php'; ?>