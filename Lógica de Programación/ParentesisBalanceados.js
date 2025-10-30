/**
 * Verifica el balanceo de los parentesis usando la estructura de datos tipo pila
 
 * @param {string} str La cadena a evaluar.
 * @returns {boolean} True si están balanceados false en caso contrario.
 */
const balanceador = (str) => {
  const pila = [];
  const mapaParentesis = {
    '(': ')',
    '[': ']',
    '{': '}'
  };
  const parentesisDeApertura = new Set(['(', '[', '{']);
  const parentesisDeCierre = new Set([')', ']', '}']);

  for (let i = 0; i < str.length; i++) {
    const parentesis = str[i];

    if (parentesisDeApertura.has(parentesis)) {
      pila.push(parentesis);
    } else if (parentesisDeCierre.has(parentesis)) {
      if (pila.length === 0) {
        return false;
      }
      
      const ultimoAbierto = pila.pop();
      
      if (mapaParentesis[ultimoAbierto] !== parentesis) {
        return false;
      }
    }
  }

  return pila.length === 0;
};

  const DigitaLosParetesis = "([])";
  const EjeBalanceaodor = balanceador(DigitaLosParetesis);
  console.log(`los parentesis "${DigitaLosParetesis}" estan balanceados :`, EjeBalanceaodor);
  const DigitaLosParetesis2 = "{[()]}";
  const EjeBalanceaodor2 = balanceador(DigitaLosParetesis2);
  console.log(`los parentesis "${DigitaLosParetesis2}" estan balanceados :`, EjeBalanceaodor2);






