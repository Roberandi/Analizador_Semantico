%{
#include <stdio.h>
#include <stdlib.h>
#include <string.h>

extern int yylex();
extern int yylineno;
void yyerror(const char *s);

/* TABLA DE SÍMBOLOS */
char tabla[100][32]; 
int total = 0;

int buscar(char* id) {
    for(int i=0; i<total; i++) if(strcmp(tabla[i], id) == 0) return 1;
    return 0;
}

void insertar(char* id) {
    if(buscar(id)) {
        printf("<div class='error'>Error Semántico: Variable '%s' ya declarada en linea %d.</div>", id, yylineno);
    } else {
        strcpy(tabla[total++], id);
        printf("<div class='success'>Semántica: Registro de '%s' exitoso.</div>", id);
    }
}
%}

%union {
    char* texto;
    int valor;
}

%token <texto> ID
%token <valor> NUM
%token INT IF ASSIGN SEMICOLON PLUS MINUS MUL DIV LPAREN RPAREN LBRACE RBRACE ERROR

%left PLUS MINUS
%left MUL DIV

%%

programa: lista ;
lista: sentencia | lista sentencia ;

sentencia: 
    INT ID SEMICOLON { insertar($2); }
    | ID ASSIGN expresion SEMICOLON {
        if(!buscar($1)) printf("<div class='error'>Error Semántico: '%s' no declarada.</div>", $1);
        else printf("<div class='success'>Semántica: Asignación a '%s' válida.</div>", $1);
    }
    | IF LPAREN expresion RPAREN LBRACE lista RBRACE
    ;

expresion: 
    NUM 
    | ID { 
        if(!buscar($1)) printf("<div class='error'>Error Semántico: Variable '%s' no definida.</div>", $1); 
    }
    | expresion PLUS expresion
    | expresion MINUS expresion
    | expresion MUL expresion
    | expresion DIV expresion
    | LPAREN expresion RPAREN
    ;

%%

void yyerror(const char *s) {
    printf("<div class='error'>Error Sintáctico: Estructura inválida.</div>");
}

int main() { return yyparse(); }