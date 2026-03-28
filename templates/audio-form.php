<form id="audioForm" class="audio-form" method="post" action="api/submit-lead.php" enctype="multipart/form-data">

    <h2>Record Your Move Details 🎤</h2>
    <p class="instructions">
        Please clearly say the following details:
        <br><br>
        • Your moving postcode  
        • Where you're moving to  
        • Property type  
        • Number of bedrooms  
        • Floor level + lift availability  
        • Your moving date  
        <br><br>
        Example:  
        “I'm moving from 10 Downy Avenue London To 39 Acacia Avenue, 2 bedroom flat, 2nd floor, no lift, moving on April 10th.”
    </p>

    <!-- Recording Controls -->
    <div class="recording-controls">
        <button id="startRecording" class="record-btn start">🎤 Start Recording</button>
        <button id="stopRecording" class="record-btn stop" disabled>Stop</button>

        <div id="recordingTimer" class="timer">00:00</div>
        <div id="recordingStatus" class="status">Not recording</div>
    </div>

    <hr>

    <!-- Backup Fields -->
    <h3>Quick Confirmation</h3>
    <p>Just in case the audio is unclear, please confirm these:</p>

    <label>From postcode</label>
    <input type="text" name="backup_from_postcode">

    <label>To postcode</label>
    <input type="text" name="backup_to_postcode">

    <label>Move date</label>
    <input type="date" name="backup_move_date">

    <hr>

    <!-- Contact Details -->
    <h3>Your Contact Details</h3>

    <label>Full name</label>
    <input type="text" name="name" required>

    <label>Email address</label>
    <input type="email" name="email" required>

    <label>Mobile number</label>
    <input type="tel" name="phone" required>

    <!-- Consent -->
    <label class="consent-box">
        <input type="checkbox" name="consent" value="yes" required>
        I agree to receive my moving quotes and understand my details will be used to generate discounted quotes via a partner (AnyVan).
    </label>

    <!-- Submit -->
    <button id="audioSubmitBtn" class="submit-btn">
        Submit My Audio & Get Quotes
    </button>

</form>

