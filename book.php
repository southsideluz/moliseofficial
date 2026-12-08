<?php require_once __DIR__ . '/auth.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Find a campsite, lodging, or RV site and manage your camping reservation.">
    <title>Book Your Stay | Molise Campgrounds</title>
    <link rel="stylesheet" href="style.min.css">
    <style>
        .booking-page { min-height: 100vh; color: #343434; }
        .booking-header { background: #343434; color: #fff; border-radius: 0 0 4rem 4rem; }
        .booking-nav { max-width: 120rem; margin: 0 auto; padding: 1.5rem 2rem; display: flex; align-items: center; justify-content: space-between; gap: 2rem; }
        .booking-brand { color: #fff; font-family: "Archivo Black", sans-serif; font-size: 2rem; }
        .booking-nav-links { display: flex; flex-wrap: wrap; gap: 2rem; }
        .booking-nav-links a, .booking-account a { color: #fff; }
        .booking-account { display: flex; align-items: center; gap: 1rem; }
        .booking-account-status { color: #f4e9e5; }
        .booking-storage-warning { margin-top: 1.5rem; padding: 1.2rem 1.5rem; border-radius: .8rem; color: #774b16; background: #fff5dc; }
        .booking-hero { max-width: 120rem; margin: 0 auto; padding: 5rem 2rem 8rem; text-align: center; }
        .booking-hero h1 { font-family: "Archivo Black", sans-serif; font-size: clamp(3.2rem, 6vw, 5.2rem); line-height: 1.15; }
        .booking-hero p { max-width: 62rem; margin: 1.5rem auto 0; color: #f4e9e5; }
        .booking-main { width: min(120rem, calc(100% - 3rem)); margin: -3.5rem auto 6rem; position: relative; }
        .booking-panel { background: #fff; border-radius: 2rem; padding: clamp(2rem, 4vw, 3.5rem); box-shadow: 0 1rem 3rem rgba(52, 52, 52, .1); }
        .booking-search { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)) auto; align-items: end; gap: 1.5rem; }
        .booking-field label, .edit-field label { display: block; margin-bottom: .6rem; font-family: "Roboto Medium", sans-serif; font-size: 1.4rem; }
        .booking-field input, .edit-field input, .edit-field select { width: 100%; min-height: 4.8rem; border: 1px solid #ddd; border-radius: .8rem; padding: .8rem 1rem; font: inherit; color: #343434; background: #fff; }
        .booking-button, .site-book-button, .manage-button, .save-button { min-height: 4.8rem; border: 0; border-radius: .8rem; padding: 0 2rem; background: #e76f51; color: #fff; font: inherit; font-family: "Roboto Medium", sans-serif; cursor: pointer; }
        .booking-button:hover, .site-book-button:hover, .manage-button:hover, .save-button:hover { background: #ce5d42; }
        .booking-filters { display: flex; flex-wrap: wrap; gap: 1rem; margin-top: 2rem; }
        .filter-option { display: inline-flex; align-items: center; gap: .8rem; padding: .8rem 1.3rem; border: 1px solid #e4d9d5; border-radius: 99rem; cursor: pointer; }
        .filter-option input { accent-color: #e76f51; }
        .section-heading { display: flex; flex-wrap: wrap; align-items: end; justify-content: space-between; gap: 1rem; margin: 4rem 0 1.5rem; }
        .section-heading h2 { font-family: "Archivo Black", sans-serif; font-size: 2.8rem; }
        .section-heading p, .booking-note, .empty-state { color: #777; }
        .site-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 2rem; }
        .site-card { overflow: hidden; border-radius: 1.5rem; background: #fff; box-shadow: 0 .6rem 2rem rgba(52, 52, 52, .08); }
        .site-card[hidden] { display: none; }
        .site-card-content { padding: 1.8rem; }
        .site-type { color: #b7533c; font-family: "Roboto Medium", sans-serif; font-size: 1.3rem; text-transform: uppercase; letter-spacing: .08em; }
        .site-card h3 { margin: .4rem 0; font-family: "Archivo Black", sans-serif; font-size: 2rem; }
        .site-card p { min-height: 5.2rem; margin-bottom: 1.5rem; color: #777; }
        .site-book-button { width: 100%; }
        .site-book-button:disabled { opacity: .65; cursor: wait; }
        .empty-state { grid-column: 1 / -1; padding: 2rem; border-radius: 1rem; background: #fff; text-align: center; }
        .booking-list { display: grid; gap: 1.5rem; }
        .reservation { padding: 2rem; border: 1px solid #eaded9; border-radius: 1.2rem; background: #fff; }
        .reservation-top { display: flex; flex-wrap: wrap; align-items: start; justify-content: space-between; gap: 1.5rem; }
        .reservation h3 { font-family: "Archivo Black", sans-serif; font-size: 2rem; }
        .reservation-details { margin-top: .7rem; color: #666; }
        .reservation-actions { display: flex; flex-wrap: wrap; gap: .8rem; }
        .manage-button { min-height: 4rem; padding: 0 1.5rem; }
        .cancel-button { min-height: 4rem; padding: 0 1.5rem; border: 1px solid #ba3f36; border-radius: .8rem; color: #ba3f36; background: #fff; font: inherit; cursor: pointer; }
        .cancel-button:hover { background: #fff2f0; }
        .reservation-editor { display: none; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 1.2rem; margin-top: 1.8rem; padding-top: 1.8rem; border-top: 1px solid #eee; }
        .reservation-editor.is-open { display: grid; }
        .editor-actions { grid-column: 1 / -1; display: flex; gap: 1rem; }
        .save-button, .editor-cancel { min-height: 4rem; }
        .editor-cancel { padding: 0 1.5rem; border: 1px solid #aaa; border-radius: .8rem; background: #fff; font: inherit; cursor: pointer; }
        .booking-note { margin-top: 1.5rem; font-size: 1.3rem; }
        .booking-footer { padding: 2.5rem 1.5rem; text-align: center; color: #666; }
        @media (max-width: 850px) { .booking-search { grid-template-columns: repeat(2, minmax(0, 1fr)); } .site-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } .reservation-editor { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 560px) { .booking-nav { align-items: flex-start; flex-direction: column; } .booking-nav-links { gap: 1.2rem; } .booking-search, .site-grid, .reservation-editor { grid-template-columns: 1fr; } .booking-button { width: 100%; } .reservation-editor .editor-actions { grid-column: 1; } }
    </style>
    <link rel="stylesheet" href="site-pages.css">
    <link rel="stylesheet" href="brand-theme.css">
    <script src="shared-site.js" defer></script>
</head>
<body class="booking-page">
    <header class="booking-header">
        <nav class="booking-nav" aria-label="Main navigation">
            <a class="booking-brand" href="index.php">Molise Campgrounds</a>
            <div class="booking-nav-links">
                <a href="index.php">Home</a>
                <a href="explore.html">Explore Molise</a>
                <a href="stay.html">How to Stay</a>
                <a href="festival.html">Festivals</a>
                <a href="contact.html">Contact</a>
                <a href="book.php" aria-current="page">Book Now</a>
                <span class="booking-account"><span class="booking-account-status" id="accountStatus">Checking account…</span><a id="accountLink" href="signin.php">Sign in</a></span>
            </div>
        </nav>
        <div class="booking-hero">
            <h1>Book your camping trip</h1>
            <p>Choose your dates, find a place to stay, and keep your reservation details all in one place.</p>
        </div>
    </header>

    <main class="booking-main">
        <section class="booking-panel" aria-labelledby="search-heading">
            <h2 id="search-heading" class="section-heading" style="margin-top:0"><span>Plan your stay</span></h2>
            <form id="searchForm">
                <div class="booking-search">
                    <div class="booking-field">
                        <label for="checkIn">Check-in</label>
                        <input id="checkIn" type="date" required>
                    </div>
                    <div class="booking-field">
                        <label for="checkOut">Check-out</label>
                        <input id="checkOut" type="date" required>
                    </div>
                    <div class="booking-field">
                        <label for="guestCount">Guests</label>
                        <input id="guestCount" type="number" min="1" max="20" value="2" required>
                    </div>
                    <button class="booking-button" type="submit">Find a site</button>
                </div>
                <fieldset class="booking-filters">
                    <legend class="booking-field"><label>Stay type</label></legend>
                    <label class="filter-option"><input type="checkbox" name="siteType" value="camping" checked> Camping</label>
                    <label class="filter-option"><input type="checkbox" name="siteType" value="lodging" checked> Lodging</label>
                    <label class="filter-option"><input type="checkbox" name="siteType" value="rv" checked> RV</label>
                </fieldset>
            </form>
        </section>

        <section aria-labelledby="sites-heading">
            <div class="section-heading">
                <h2 id="sites-heading">Places to stay</h2>
                <p id="resultsCount" aria-live="polite">Choose your dates and a stay type.</p>
            </div>
            <div class="site-grid" id="siteGrid">
                <article class="site-card" data-type="camping" data-site-id="woodland-campsite">
                    <div class="site-card-content"><span class="site-type">Camping</span><h3>Woodland Campsite</h3><p>Enjoy a peaceful getaway surrounded by tall trees and natural woodland scenery. This spacious tent site offers a level area for pitching your tent, a nearby fire ring, and a picnic table for outdoor meals. It's an ideal spot for campers looking to unwind, explore nearby hiking trails, and enjoy a quiet night beneath the stars.</p><button class="site-book-button" type="button">Book this site</button></div>
                </article>
                <article class="site-card" data-type="camping" data-site-id="riverside-tent-site">
                    <div class="site-card-content"><span class="site-type">Camping</span><h3>Riverside Tent Site</h3><p>Wake up to the relaxing sounds of flowing water at this scenic riverside tent site. Set on a grassy area near the river, the site provides space for your tent, a picnic table, and a fire ring for evening campfires where permitted. Spend your days fishing, enjoying the water views, or relaxing outdoors in a peaceful natural setting.</p><button class="site-book-button" type="button">Book this site</button></div>
                </article>
                <article class="site-card" data-type="lodging" data-site-id="mountain-cabin">
                    <div class="site-card-content"><span class="site-type">Lodging</span><h3>Mountain Cabin</h3><p>Escape to a cozy mountain cabin surrounded by forest scenery and fresh mountain air. This rustic retreat offers comfortable sleeping space, a private bathroom, a small kitchenette, and a covered porch for enjoying the views. Whether you're planning a quiet weekend away or a base for hiking and sightseeing, this cabin provides a comfortable alternative to traditional tent camping.</p><button class="site-book-button" type="button">Book this site</button></div>
                </article>
                <article class="site-card" data-type="lodging" data-site-id="forest-glamping-tent">
                    <div class="site-card-content"><span class="site-type">Lodging</span><h3>Forest Glamping Tent</h3><p>Experience the outdoors with a little extra comfort in our forest glamping tent. Set on a raised platform among the trees, this furnished canvas tent features a comfortable bed, seating, soft lighting, and a small outdoor deck. Enjoy the atmosphere of camping without needing to bring all your own gear, while still having easy access to nature trails and outdoor activities.</p><button class="site-book-button" type="button">Book this site</button></div>
                </article>
                <article class="site-card" data-type="rv" data-site-id="meadow-rv-site">
                    <div class="site-card-content"><span class="site-type">RV</span><h3>Meadow RV Site</h3><p>Park your RV in a spacious site overlooking an open meadow with plenty of room to relax outside. The level parking pad makes setup convenient, while a picnic table provides a comfortable place for meals and gathering with family or friends. This site is suited to travelers looking for a peaceful campground stay with convenient access to shared facilities. Check the site details for RV length limits and available hookups before booking.</p><button class="site-book-button" type="button">Book this site</button></div>
                </article>
                <article class="site-card" data-type="rv" data-site-id="lakeview-rv-site">
                    <div class="site-card-content"><span class="site-type">RV</span><h3>Lakeview RV Site</h3><p>Enjoy a relaxing RV getaway at a scenic site with views of the nearby lake. Settle in after a day of fishing, paddling, or walking along the waterfront, then unwind outside as the sun sets over the water. The site offers a designated RV parking area and space to enjoy the outdoors. Review the listed hookup options, vehicle length restrictions, and lake access details when planning your stay.</p><button class="site-book-button" type="button">Book this site</button></div>
                </article>
            </div>
        </section>

        <section aria-labelledby="reservations-heading">
            <div class="section-heading">
                <h2 id="reservations-heading">Your reservations</h2>
                <p>Modify the details or cancel a reservation at any time.</p>
            </div>
            <div class="booking-list" id="bookingList" aria-live="polite"></div>
            <p class="booking-storage-warning" id="storageWarning" hidden></p>
            <p class="booking-note" id="bookingNote">This demo does not process payments or check real site availability.</p>
        </section>
    </main>
    <footer class="site-footer">
        <div class="container">
            <div class="site-footer__inner">
                <div class="site-footer__about">
                    <h2>Molise Campgrounds</h2>
                    <p>Find inspiration for an outdoor escape, explore the region, and plan a stay in Molise.</p>
                </div>
                <nav aria-label="Footer navigation">
                    <ul class="site-footer__links">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="explore.html">Explore Molise</a></li>
                        <li><a href="stay.html">How to Stay</a></li>
                        <li><a href="festival.html">Festivals</a></li>
                        <li><a href="contact.html">Contact</a></li>
                        <li><a href="book.php">Book Now</a></li>
                    </ul>
                </nav>
            </div>
            <p class="site-footer__copy">&copy; Molise Campgrounds</p>
        </div>
    </footer>

    <script>
        (function () {
            'use strict';

            const storageKey = 'moliseCampingReservations';
            const siteCards = Array.from(document.querySelectorAll('.site-card'));
            const searchForm = document.getElementById('searchForm');
            const checkInInput = document.getElementById('checkIn');
            const checkOutInput = document.getElementById('checkOut');
            const guestCountInput = document.getElementById('guestCount');
            const siteGrid = document.getElementById('siteGrid');
            const resultsCount = document.getElementById('resultsCount');
            const bookingList = document.getElementById('bookingList');
            const accountStatus = document.getElementById('accountStatus');
            const accountLink = document.getElementById('accountLink');
            const storageWarning = document.getElementById('storageWarning');
            const bookingNote = document.getElementById('bookingNote');
            const siteNames = {};
            let reservations = [];
            let accountUser = null;
            let csrfToken = '';
            let accountStorage = false;
            let storageReady = false;
            const now = new Date();
            const today = [
                now.getFullYear(),
                String(now.getMonth() + 1).padStart(2, '0'),
                String(now.getDate()).padStart(2, '0')
            ].join('-');

            checkInInput.min = today;
            checkOutInput.min = today;

            siteCards.forEach(function (card) {
                card.querySelector('.site-book-button').disabled = true;
                siteNames[card.dataset.siteId] = {
                    name: card.querySelector('h3').textContent,
                    type: card.dataset.type
                };
            });

            function loadLocalReservations() {
                try {
                    const saved = JSON.parse(localStorage.getItem(storageKey) || '[]');
                    if (!Array.isArray(saved)) {
                        throw new Error('Saved reservation data is not a list.');
                    }
                    return saved;
                } catch (error) {
                    console.error('Unable to load saved reservations.', error);
                    storageWarning.hidden = false;
                    storageWarning.textContent = 'Could not read saved reservations from this browser. The stored booking data may be damaged.';
                    return [];
                }
            }

            function setAccountDisplay() {
                if (accountUser) {
                    accountStatus.textContent = 'Signed in as ' + accountUser;
                    accountLink.textContent = 'Log out';
                    accountLink.href = 'logout.php';
                    bookingNote.textContent = 'Your reservations are saved to your account and stay there until you modify or cancel them. This demo does not process payments or check real site availability.';
                } else {
                    accountStatus.textContent = 'Not signed in';
                    accountLink.textContent = 'Sign in';
                    accountLink.href = 'signin.php';
                    bookingNote.textContent = 'Reservations are saved in this browser only. Sign in to save them to your account. This demo does not process payments or check real site availability.';
                }
            }

            async function initializeReservations() {
                try {
                    const response = await fetch('reservations.php', { credentials: 'same-origin' });
                    if (!response.ok && response.status !== 401) {
                        throw new Error('Reservation service returned HTTP ' + response.status + '.');
                    }
                    if (response.ok) {
                        const data = await response.json();
                        if (typeof data.user === 'string' && Array.isArray(data.reservations)) {
                            accountUser = data.user;
                            csrfToken = data.csrfToken;
                            accountStorage = true;
                            reservations = data.reservations;
                        } else if (data.user === null && Array.isArray(data.reservations)) {
                            reservations = loadLocalReservations();
                        } else {
                            throw new Error('Reservation service returned invalid account data.');
                        }
                    } else {
                        reservations = loadLocalReservations();
                    }
                } catch (error) {
                    console.error('Unable to connect to the account reservation service.', error);
                    reservations = loadLocalReservations();
                    storageWarning.hidden = false;
                    storageWarning.textContent = 'Account reservations could not be reached. Any bookings made now will only be saved in this browser; check that the site is running through XAMPP to sync with your account.';
                }
                setAccountDisplay();
                renderReservations();
                storageReady = true;
                siteCards.forEach(function (card) {
                    card.querySelector('.site-book-button').disabled = false;
                });
            }

            async function saveReservation(action, reservation, id) {
                if (accountStorage) {
                    try {
                        const payload = { action: action };
                        if (action === 'create') payload.reservation = reservation;
                        if (action === 'update') {
                            payload.id = id;
                            payload.reservation = reservation;
                        }
                        if (action === 'delete') payload.id = id;

                        const response = await fetch('reservations.php', {
                            method: 'POST',
                            credentials: 'same-origin',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-Token': csrfToken
                            },
                            body: JSON.stringify(payload)
                        });
                        const data = await response.json();
                        if (!response.ok || !Array.isArray(data.reservations)) {
                            throw new Error(data.error || 'The reservation could not be saved.');
                        }
                        reservations = data.reservations;
                        renderReservations();
                        return true;
                    } catch (error) {
                        console.error('Unable to save account reservation.', error);
                        window.alert(error.message || 'Could not save your account reservation. Please try again.');
                        return false;
                    }
                }

                let updatedReservations = reservations.slice();
                if (action === 'create') {
                    reservation.id = (window.crypto && window.crypto.randomUUID)
                        ? window.crypto.randomUUID()
                        : String(Date.now()) + Math.random().toString(16).slice(2);
                    updatedReservations.push(reservation);
                } else if (action === 'update') {
                    updatedReservations = updatedReservations.map(function (savedReservation) {
                        return savedReservation.id === id ? reservation : savedReservation;
                    });
                } else if (action === 'delete') {
                    updatedReservations = updatedReservations.filter(function (savedReservation) {
                        return savedReservation.id !== id;
                    });
                }

                try {
                    localStorage.setItem(storageKey, JSON.stringify(updatedReservations));
                    reservations = updatedReservations;
                    renderReservations();
                    return true;
                } catch (error) {
                    console.error('Unable to save reservations in this browser.', error);
                    window.alert('Your reservation could not be saved in this browser. Check your browser storage settings and try again.');
                    return false;
                }
            }

            function formatDate(date) {
                return new Date(date + 'T00:00:00').toLocaleDateString(undefined, {
                    year: 'numeric',
                    month: 'short',
                    day: 'numeric'
                });
            }

            function validateDates(start, end) {
                if (!start || !end || start < today || end <= start) {
                    window.alert('Choose a check-in date today or later, and a check-out date after check-in.');
                    return false;
                }
                return true;
            }

            function selectedTypes() {
                return Array.from(document.querySelectorAll('input[name="siteType"]:checked')).map(function (input) {
                    return input.value;
                });
            }

            function updateResults() {
                const types = selectedTypes();
                let visibleCount = 0;
                siteCards.forEach(function (card) {
                    const visible = types.includes(card.dataset.type);
                    card.hidden = !visible;
                    if (visible) visibleCount += 1;
                });
                resultsCount.textContent = visibleCount
                    ? visibleCount + (visibleCount === 1 ? ' site matches your stay type.' : ' sites match your stay type.')
                    : 'No sites match those stay types. Select another option to see more.';
            }

            function renderReservations() {
                bookingList.replaceChildren();
                if (reservations.length === 0) {
                    const emptyMessage = document.createElement('p');
                    emptyMessage.className = 'empty-state';
                    emptyMessage.textContent = 'You do not have any reservations yet. Choose a site above to get started.';
                    bookingList.appendChild(emptyMessage);
                    return;
                }

                reservations.forEach(function (reservation) {
                    const site = siteNames[reservation.siteId];
                    if (!site) return;

                    const article = document.createElement('article');
                    article.className = 'reservation';
                    article.dataset.reservationId = reservation.id;

                    const top = document.createElement('div');
                    top.className = 'reservation-top';
                    const summary = document.createElement('div');
                    const title = document.createElement('h3');
                    title.textContent = site.name;
                    const details = document.createElement('p');
                    details.className = 'reservation-details';
                    details.textContent = site.type.charAt(0).toUpperCase() + site.type.slice(1) + ' · ' +
                        formatDate(reservation.checkIn) + ' – ' + formatDate(reservation.checkOut) + ' · ' +
                        reservation.guests + (reservation.guests === 1 ? ' guest' : ' guests');
                    summary.append(title, details);

                    const actions = document.createElement('div');
                    actions.className = 'reservation-actions';
                    const editButton = document.createElement('button');
                    editButton.className = 'manage-button';
                    editButton.type = 'button';
                    editButton.textContent = 'Modify';
                    editButton.setAttribute('aria-expanded', 'false');
                    const cancelButton = document.createElement('button');
                    cancelButton.className = 'cancel-button';
                    cancelButton.type = 'button';
                    cancelButton.textContent = 'Cancel reservation';
                    actions.append(editButton, cancelButton);
                    top.append(summary, actions);

                    const editor = document.createElement('form');
                    editor.className = 'reservation-editor';
                    editor.innerHTML =
                        '<div class="edit-field"><label>Site</label><select name="siteId" required></select></div>' +
                        '<div class="edit-field"><label>Check-in</label><input name="checkIn" type="date" required></div>' +
                        '<div class="edit-field"><label>Check-out</label><input name="checkOut" type="date" required></div>' +
                        '<div class="edit-field"><label>Guests</label><input name="guests" type="number" min="1" max="20" required></div>' +
                        '<div class="editor-actions"><button class="save-button" type="submit">Save changes</button>' +
                        '<button class="editor-cancel" type="button">Keep current booking</button></div>';
                    const siteSelect = editor.querySelector('[name="siteId"]');
                    siteCards.forEach(function (card) {
                        const option = document.createElement('option');
                        option.value = card.dataset.siteId;
                        option.textContent = card.querySelector('h3').textContent;
                        siteSelect.appendChild(option);
                    });
                    siteSelect.value = reservation.siteId;
                    editor.querySelector('[name="checkIn"]').value = reservation.checkIn;
                    editor.querySelector('[name="checkOut"]').value = reservation.checkOut;
                    editor.querySelector('[name="checkIn"]').min = today;
                    editor.querySelector('[name="checkOut"]').min = reservation.checkIn > today ? reservation.checkIn : today;
                    editor.querySelector('[name="guests"]').value = reservation.guests;

                    editButton.addEventListener('click', function () {
                        const open = editor.classList.toggle('is-open');
                        editButton.setAttribute('aria-expanded', String(open));
                    });
                    editor.querySelector('[name="checkIn"]').addEventListener('change', function (event) {
                        editor.querySelector('[name="checkOut"]').min = event.target.value > today ? event.target.value : today;
                    });
                    editor.querySelector('.editor-cancel').addEventListener('click', function () {
                        editor.classList.remove('is-open');
                        editButton.setAttribute('aria-expanded', 'false');
                    });
                    editor.addEventListener('submit', async function (event) {
                        event.preventDefault();
                        const formData = new FormData(editor);
                        const checkIn = formData.get('checkIn');
                        const checkOut = formData.get('checkOut');
                        const guests = Number(formData.get('guests'));
                        if (!validateDates(checkIn, checkOut) || !editor.reportValidity()) return;
                        await saveReservation('update', {
                            id: reservation.id,
                            siteId: formData.get('siteId'),
                            checkIn: checkIn,
                            checkOut: checkOut,
                            guests: guests
                        }, reservation.id);
                    });
                    cancelButton.addEventListener('click', function () {
                        if (!window.confirm('Cancel your reservation for ' + site.name + '?')) return;
                        saveReservation('delete', null, reservation.id);
                    });

                    article.append(top, editor);
                    bookingList.appendChild(article);
                });
            }

            searchForm.addEventListener('submit', function (event) {
                event.preventDefault();
                if (!searchForm.reportValidity() || !validateDates(checkInInput.value, checkOutInput.value)) return;
                updateResults();
                document.getElementById('sites-heading').scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
            checkInInput.addEventListener('change', function () {
                checkOutInput.min = checkInInput.value > today ? checkInInput.value : today;
            });
            document.querySelectorAll('input[name="siteType"]').forEach(function (input) {
                input.addEventListener('change', updateResults);
            });

            siteGrid.addEventListener('click', function (event) {
                const button = event.target.closest('.site-book-button');
                if (!button) return;
                if (!storageReady) return;
                if (!searchForm.reportValidity() || !validateDates(checkInInput.value, checkOutInput.value)) {
                    searchForm.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    return;
                }
                const card = button.closest('.site-card');
                const reservation = {
                    siteId: card.dataset.siteId,
                    checkIn: checkInInput.value,
                    checkOut: checkOutInput.value,
                    guests: Number(guestCountInput.value)
                };
                saveReservation('create', reservation).then(function (saved) {
                    if (saved) {
                    document.getElementById('reservations-heading').scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                });
            });

            initializeReservations();
        }());
    </script>
</body>
</html>