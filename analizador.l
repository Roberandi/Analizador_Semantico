%{
#include <string.h>
#include "sintactico.tab.h"
%}

%option yylineno

%%
"int"       { return INT; }
"if"        { return IF; }
[a-zA-Z_][a-zA-Z0-9_]* { yylval.texto = strdup(yytext); return ID; }
[0-9]+      { yylval.valor = atoi(yytext); return NUM; }
"="         { return ASSIGN; }
"+"         { return PLUS; }
"-"         { return MINUS; }
"*"         { return MUL; }
"/"         { return DIV; }
"("         { return LPAREN; }
")"         { return RPAREN; }
"{"         { return LBRACE; }
"}"         { return RBRACE; }
";"         { return SEMICOLON; }
[ \t\n]+    { /* ignorar */ }
.           { return ERROR; }
%%

int yywrap() { return 1; }