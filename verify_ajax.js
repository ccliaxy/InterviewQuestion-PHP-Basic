
// Get the required elements from the HTML document.
const verificationForm = document.getElementById("verificationForm");
const usernameInput = document.getElementById("username");
const submitButton = document.getElementById("submitButton");
const resultMessage = document.getElementById("resultMessage");

function displayMessage(message, type) {
    resultMessage.textContent = message;
    resultMessage.className = `message ${type}`;
}

verificationForm.addEventListener("submit", async function (event) {

    event.preventDefault();

    const username = usernameInput.value;

    if (username.trim() === "") {
        displayMessage("Please enter a username.", "error");
        usernameInput.focus();
        return;
    }
    
    submitButton.disabled = true;
    submitButton.textContent = "Verifying...";

    displayMessage("Verifying username...", "info");

    try {
  
        const response = await fetch("info.php", {
            method: "POST",
            body: new URLSearchParams({
                username: username
            })
        });

        if (!response.ok) {
            throw new Error("Request failed.");
        }

        const result = await response.json();

        if (result.success) {
            displayMessage(result.message, "success");
        } else {
            displayMessage(result.message, "error");
        }

    } catch (error) {
        displayMessage(
            "Unable to verify username. Please try again.",
            "error"
        );

        console.error("Verification failed:", error);

    } finally {
        submitButton.disabled = false;
        submitButton.textContent = "Submit";
    }
});
