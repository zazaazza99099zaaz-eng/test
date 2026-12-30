const searchInput = document.getElementById("search");
const rows = [...document.querySelectorAll("#statusTable tr")];
const emptyMessage = document.getElementById("empty");

searchInput.addEventListener("input", () => {
  const query = searchInput.value.trim().toLowerCase();
  let visibleCount = 0;

  rows.forEach((row) => {
    const matches = row.textContent.toLowerCase().includes(query);
    row.hidden = !matches;
    if (matches) visibleCount++;
  });

  emptyMessage.hidden = visibleCount !== 0;
});
