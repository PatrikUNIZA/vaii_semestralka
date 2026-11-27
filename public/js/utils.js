function toMinutes(time) {
    const [hours, minutes] = time.split(":").map(Number);
    return hours * 60 + minutes;
}

function formatMinutes(total) {
    const minutes = String(total % 60).padStart(2, "0");
    return `${Math.floor(total / 60)}:${minutes}`;
}
