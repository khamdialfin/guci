function filterPost(cat) {
  const posts = document.querySelectorAll('.post');

  posts.forEach(p => {
    p.style.display =
      cat === 'all' || p.classList.contains(cat)
        ? 'block'
        : 'none';
  });
}
