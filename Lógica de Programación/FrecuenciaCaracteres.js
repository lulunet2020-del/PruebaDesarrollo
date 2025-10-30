/**
 * Cuenta la frecuencia de cada caracter en una cadena dada.
 *
 * @param {string} cadena La cadena de texto a procesar.
 * @returns {Object.<string, number>} Un objeto donde las claves son los caracteres 
 *          y los valores son sus frecuencias (conteo).
 */
const contarFrecuenciaDeCaracteres = (cadena) => {
  // Objeto para almacenar las frecuencias. Las claves serán los caracteres.
  const frecuencias = {};

  // Iteramos sobre cada caracter de la cadena.
  for (let i = 0; i < cadena.length; i++) {
    const caracter = cadena[i];

    // Si el caracter ya existe como clave en nuestro objeto de frecuencias, 
    // incrementamos su contador en 1.
    if (frecuencias[caracter]) {
      frecuencias[caracter]++;
    } 
    // Si es la primera vez que vemos este caracter, lo inicializamos en 1.
    else {
      frecuencias[caracter] = 1;
    }
  }
  return frecuencias;
};
const texto1 = "programacion";
const resultado1 = contarFrecuenciaDeCaracteres(texto1);
console.log(`Frecuencia de caracteres en "${texto1}":`, resultado1);
// Salida esperada:
// { p: 1, r: 2, o: 2, g: 1, a: 2, m: 1, c: 1, i: 1, n: 1 }
