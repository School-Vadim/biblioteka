document.addEventListener("DOMContentLoaded", () => {
    const input = document.getElementById("search");
    const btn = document.getElementById("searchBtn");
    const resultsBox = document.getElementById("book-results");

    function searchBooks() {
        let query = input.value;
        fetch("search.php?q=" + encodeURIComponent(query))
            .then(res => res.json())
            .then(data => {
                resultsBox.innerHTML = "";
                if (data.length === 0) {
                    resultsBox.innerHTML = "<div>Brak wyników.</div>";
                    return;
                }
                data.forEach(book => {
                    let div = document.createElement("div");
                    div.textContent = `${book.title} – ${book.autor} (${book.year})`;
                    resultsBox.appendChild(div);
                });
            });
    }

    btn.addEventListener("click", searchBooks);

    input.addEventListener("keypress", e => {
        if (e.key === "Enter") {
            e.preventDefault();
            searchBooks();
        }
    });
});
