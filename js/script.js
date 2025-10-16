
  function rechercherFormation() {
    const input = document.getElementById("searchInput").value.toLowerCase();
    if (!input.trim()) {
      alert("Veuillez entrer un mot-clé de formation.");
      return;
    }

    const formations = ["html", "css", "javascript", "python", "sql", "informatique", "comptabilite", "gestion"];
    const match = formations.find(f => input.includes(f));

    if (match) {
      window.location.href = "formations.html";
    } else {
      alert("Formation non trouvée. Essayez un autre mot-clé.");
    }
  }