// Weekly working hours editor: disable the time fields of closed days.
document.querySelectorAll('.days-toggle').forEach((toggle) => {
    const day = toggle.dataset.day;

    const fields = ['start_time', 'end_time', 'break_start', 'break_end']
        .map((field) => document.querySelector(`[name="days[${day}][${field}]"]`))
        .filter((input) => input !== null);

    const sync = () => {
        fields.forEach((field) => {
            field.disabled = !toggle.checked;
        });
    };

    toggle.addEventListener('change', sync);
    sync();
});
