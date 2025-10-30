/**
 * Implementa el desafío FizzBuzz extendido para números del 1 al 100.
 */
const fizzBuzzExtendido = () => {
  // Iteramos desde el número 1 hasta el 100 (solo positivos)
  for (let i = 1; i <= 100; i++) {
    // Variable para almacenar la salida (Fizz, Buzz, FizzBuzz o el número)
    let salida = "";

    // 1. Verificamos si es divisible por 3.
    if (i % 3 === 0) {
      salida += "Fizz";
    }

    // 2. Verificamos si es divisible por 5.
    if (i % 5 === 0) {
      salida += "Buzz";
    }

    // 3. Imprimimos el resultado.
    // Si 'salida' está vacío, significa que no fue divisible ni por 3 ni por 5.
    // En ese caso, imprimimos el número 'i'.
    // De lo contrario, imprimimos la cadena acumulada ("Fizz", "Buzz", o "FizzBuzz").
    console.log(salida === "" ? i : salida);
  }
};
fizzBuzzExtendido();
