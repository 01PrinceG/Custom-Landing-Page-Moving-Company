/* ----------------------------------------------------
   MANUAL FORM SUBMISSION (AJAX → admin-ajax.php)
---------------------------------------------------- */

const manualSubmitBtn = document.getElementById("manualSubmitBtn");

if (manualSubmitBtn) {
    manualSubmitBtn.addEventListener("click", function () {

        const form = document.getElementById("manualForm");
        const formData = new FormData(form);

        // Add action for WordPress AJAX
        formData.append("action", "mlp_submit_manual");

        fetch(mlp_ajax.ajax_url, {
            method: "POST",
            body: formData
        })
        .then(res => res.json())
        .then(response => {
            if (response.success) {
                alert("Your moving quote request has been submitted!");
                form.reset();
            } else {
                alert("Error: " + response.data);
            }
        })
        .catch(err => {
            alert("Something went wrong submitting the form.");
            console.error(err);
        });
    });
}



/* ----------------------------------------------------
   AUDIO FORM SUBMISSION (AJAX → /api/submit-lead.php)
---------------------------------------------------- */
const audioSubmitBtn = document.getElementById("audioSubmitBtn");

if (audioSubmitBtn) {
    audioSubmitBtn.addEventListener("click", function (e) {
        e.preventDefault(); // stop default GET submission

        const form = document.getElementById("audioForm");
        const formData = new FormData(form);

        // Attach audio blob from recorder.js
        if (!form.audioBlob) {
            // Instead of alert, show inline message
            const statusDisplay = document.getElementById("recordingStatus");
            statusDisplay.textContent = "Please record your move details first.";
            statusDisplay.style.color = "red";
            return;
        }

        formData.append("audio", form.audioBlob, "recording.wav");

        fetch("api/submit-lead.php", {
            method: "POST",
            body: formData
        })
        .then(res => {
            if (res.redirected) {
                window.location.href = res.url; // follow PHP redirect
            } else {
                return res.text();
            }
        })
        .then(response => {
            if (response) {
                console.log(response); // keep in console, not alert
                window.location.href = "success.php"; // fallback redirect
            }
        })
        .catch(err => {
            const statusDisplay = document.getElementById("recordingStatus");
            statusDisplay.textContent = "Error submitting your audio.";
            statusDisplay.style.color = "red";
            console.error(err);
        });
    });
}
