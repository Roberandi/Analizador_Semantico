# A n a l i z a d o r _ S e m á n t i c o 🧬

Este es el tercer nivel de la fase frontal de un compilador. Mientras que los analizadores léxico y sintáctico se encargan de la forma, el **Analizador Semántico** se encarga del **significado** y la coherencia lógica del código.

## 🧠 Lógica Semántica (Capítulo 4)
En este proyecto, implementamos la **Tabla de Símbolos**, una estructura de datos esencial que permite al compilador "recordar" las variables declaradas.

### Funcionalidades Clave:
* **Validación de Declaración**: El sistema impide el uso de variables que no han sido previamente registradas con el token `INT`.
* **Prevención de Reduplicación**: Detecta si una variable intenta ser declarada más de una vez en el mismo ámbito.
* **Traducción Dirigida por la Sintaxis (SDT)**: Se insertaron acciones en C dentro de las reglas de Bison para gestionar la tabla de símbolos en tiempo real.



## 🛠️ Instalación y Compilación
Requiere **GCC**, **Flex** y **Bison** configurados.

```powershell
# Generar archivos de Bison
.\win_bison.exe -d sintactico.y

# Generar archivos de Flex
.\win_flex.exe analizador.l

# Compilar motor semántico
gcc sintactico.tab.c lex.yy.c -o semantico.exe