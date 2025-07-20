document.addEventListener('DOMContentLoaded', function () {
    function createRoom() {
        const roomId = prompt('Enter Room ID:');
        if (roomId) {
            const xhr = new XMLHttpRequest();
            xhr.open('POST', 'createRoom.php', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            xhr.onreadystatechange = function () {
                if (xhr.readyState === XMLHttpRequest.DONE) {
                    const response = JSON.parse(xhr.responseText);
                    if (response.success) {
                        alert(response.message);
                    } else {
                        alert(`Room creation failed: ${response.message}`);
                    }
                }
            };
            xhr.send(`roomId=${roomId}`);
        }
    }
});
