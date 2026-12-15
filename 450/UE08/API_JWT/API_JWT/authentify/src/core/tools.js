
function uniqidGenerator(prefix = '', more_entropy = false) {
  let uniq = prefix + Math.floor(Date.now() / 1000).toString(16); // Horodatage
  uniq += Math.floor(Math.random() * 0x75bcd15).toString(16); // Partie aléatoire

  if (more_entropy) {
    uniq += (Math.random() * 10).toFixed(8).toString(); // Plus d'entropie
  }

  return uniq;
}

module.exports = { uniqidGenerator };