/* ----------------------------------------------------
   AUDIO RECORDING LOGIC (MediaRecorder API)
---------------------------------------------------- */

let mediaRecorder;
let audioChunks = [];
let recording = false;
let timerInterval;
let seconds = 0;

// UI elements
const startBtn = document.getElementById("startRecording");
const stopBtn = document.getElementById("stopRecording");
const timerDisplay = document.getElementById("recordingTimer");
const statusDisplay = document.getElementById("recordingStatus");

// Only run if audio form exists
if (startBtn && stopBtn) {

    /* -----------------------------
       START RECORDING
    ----------------------------- */
    startBtn.addEventListener("click", async () => {
        try {
            const stream = await navigator.mediaDevices.getUserMedia({ audio: true });

            mediaRecorder = new MediaRecorder(stream);
            audioChunks = [];
            recording = true;
            seconds = 0;

            statusDisplay.textContent = "Recording...";
            statusDisplay.style.color = "red";

            startBtn.disabled = true;
            stopBtn.disabled = false;

            // Start timer
            timerInterval = setInterval(() => {
                seconds++;
                timerDisplay.textContent = formatTime(seconds);

                // Auto-stop at 90 seconds
                if (seconds >= 90) {
                    stopBtn.click();
                }
            }, 1000);

            mediaRecorder.start();

            mediaRecorder.ondataavailable = e => {
                audioChunks.push(e.data);
            };

        } catch (err) {
            alert("Microphone access denied or unavailable.");
            console.error("Microphone error:", err);
        }
    });


    /* -----------------------------
       STOP RECORDING
    ----------------------------- */
    stopBtn.addEventListener("click", () => {
        if (!recording) return;

        recording = false;
        clearInterval(timerInterval);

        startBtn.disabled = false;
        stopBtn.disabled = true;

        statusDisplay.textContent = "Processing audio...";
        statusDisplay.style.color = "orange";

        mediaRecorder.stop();

        mediaRecorder.onstop = () => {
            try {
                const audioBlob = new Blob(audioChunks, { type: "audio/wav" });

                console.log("Audio blob size:", audioBlob.size);

                if (audioBlob.size === 0) {
                    statusDisplay.textContent = "Recording failed. Try again.";
                    statusDisplay.style.color = "red";
                    return;
                }

                // Attach audio blob to form
                const form = document.getElementById("audioForm");
                form.audioBlob = audioBlob; // store blob for form-handler.js

                statusDisplay.textContent = "Recording saved ✔";
                statusDisplay.style.color = "green";

            } catch (err) {
                console.error("Audio processing error:", err);
                statusDisplay.textContent = "Error processing audio.";
                statusDisplay.style.color = "red";
            }
        };
    });
}


/* ----------------------------------------------------
   FORMAT TIMER (00:00)
---------------------------------------------------- */
function formatTime(sec) {
    const m = String(Math.floor(sec / 60)).padStart(2, "0");
    const s = String(sec % 60).padStart(2, "0");
    return `${m}:${s}`;
}
