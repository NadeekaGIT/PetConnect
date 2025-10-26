// Simple filter for pets
const buttons = document.querySelectorAll('.filter-buttons .btn');
const pets = document.querySelectorAll('.pet-card');

buttons.forEach(btn => {
    btn.addEventListener('click', () => {
        // remove active from all buttons
        buttons.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        const type = btn.dataset.type;

        pets.forEach(pet => {
            if (type === 'all' || pet.dataset.type === type) {
                pet.style.display = 'block'; // show
            } else {
                pet.style.display = 'none'; // hide
            }
        });
    });
});

