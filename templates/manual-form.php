<form id="manualForm" class="multi-step-form" method="post" action="/moving/api/submit-lead.php">

    <!-- STEP 1: MOVE DETAILS -->
    <div class="form-step active" data-step="1">
        <h2>Move Details</h2>

        <label>Moving from postcode</label>
        <input type="text" name="from_postcode" required>

        <label>Moving to postcode</label>
        <input type="text" name="to_postcode" required>

        <label>Property type</label>
        <select name="property_type" required>
            <option value="">Select</option>
            <option value="Flat">Flat</option>
            <option value="House">House</option>
            <option value="Office">Office</option>
        </select>

        <label>Floor level</label>
        <select name="floor_level" required>
            <option value="">Select</option>
            <option value="Ground">Ground</option>
            <option value="1st">1st</option>
            <option value="2nd">2nd</option>
            <option value="3rd+">3rd+</option>
        </select>

        <label>Lift available</label>
        <select name="lift" required>
            <option value="">Select</option>
            <option value="Yes">Yes</option>
            <option value="No">No</option>
        </select>

        <button class="next-step">Next</button>
    </div>


    <!-- STEP 2: MOVE SIZE -->
    <div class="form-step" data-step="2">
        <h2>Move Size</h2>

        <label>Number of bedrooms</label>
        <select name="bedrooms" required>
            <option value="">Select</option>
            <option value="1">1 Bedroom</option>
            <option value="2">2 Bedrooms</option>
            <option value="3">3 Bedrooms</option>
            <option value="4+">4+ Bedrooms</option>
        </select>

        <label>Estimated move size</label>
        <select name="move_size" required>
            <option value="">Select</option>
            <option value="Small">Small</option>
            <option value="Medium">Medium</option>
            <option value="Large">Large</option>
        </select>

        <button class="prev-step">Back</button>
        <button class="next-step">Next</button>
    </div>


    <!-- STEP 3: MOVE DATE -->
    <div class="form-step" data-step="3">
        <h2>Move Date</h2>

        <label>Preferred move date</label>
        <input type="date" name="move_date" required>

        <label>Flexible dates</label>
        <select name="flexible" required>
            <option value="">Select</option>
            <option value="Yes">Yes</option>
            <option value="No">No</option>
        </select>

        <button class="prev-step">Back</button>
        <button class="next-step">Next</button>
    </div>


    <!-- STEP 4: CONTACT DETAILS -->
    <div class="form-step" data-step="4">
        <h2>Your Contact Details</h2>

        <label>Full name</label>
        <input type="text" name="name" required>

        <label>Email address</label>
        <input type="email" name="email" required>

        <label>Mobile number</label>
        <input type="tel" name="phone" required>

        <button class="prev-step">Back</button>
        <button class="next-step">Next</button>
    </div>


    <!-- STEP 5: CONSENT -->
    <div class="form-step" data-step="5">
        <h2>Consent</h2>

        <label class="consent-box">
            <input type="checkbox" name="consent" value="yes" required>
            I agree to receive my moving quotes and understand my details will be used to generate discounted quotes via a partner (AnyVan).
        </label>

        <button class="prev-step">Back</button>
        <button id="manualSubmitBtn" class="submit-btn">Get My Discounted Moving Quotes</button>
    </div>

</form>
