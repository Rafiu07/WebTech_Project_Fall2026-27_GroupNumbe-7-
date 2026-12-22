function validateApplication() {
    var messageField = document.getElementById("message");
    if (!messageField) {
        return true;
    }

    var Message = messageField.value.trim();
    var MessageError = "";

    if (Message.length > 500) {
        MessageError = "Message must be 500 characters or less";
    }

    document.getElementById("MessageError").innerHTML = MessageError;

    if (MessageError != "") {
        return false;
    }
    return true;
}
