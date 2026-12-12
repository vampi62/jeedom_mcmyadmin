# Registo de alterações do plugin mcmyadmin

>**IMPORTANTE**
>
>Se não houver informações sobre a atualização, isso significa que esta diz respeito apenas à atualização da documentação, da tradução ou do texto.

# 08/12/2026 (beta)
- widget reconstruído com base no modelo do plugin Snapmaker: modelo `mcmyadmin.html` e componentes (base, jogadores, chat, gravações, configuração, barra de navegação); todos os valores são atualizados em tempo real
- traduções: todos os textos passam pelo mecanismo do Jeedom; o estado do servidor foi registado com as suas chaves `{{ }}` e nunca foi traduzido
- comandos descritos em `core/config/commands.json` ; os novos equipamentos têm nomes de comandos em francês, traduzidos (os nomes dos comandos existentes não se alteram)
- confirmação antes do encerramento, encerramento forçado do servidor e expulsão de um jogador; envio de uma mensagem no chat com a tecla Enter
- a secção «falha» é apresentada apenas se o McMyAdmin indicar uma falha
- as tabelas (jogadores, chat, configuração) apresentam os valores como texto: já não é possível inserir código HTML
- a palavra-passe já não aparece nos registos de depuração
- eliminação do ficheiro `core/template/dashboard/mcmyadmin.css`, que não estava carregado em lado nenhum

# 01/09/2024
- remoção dos últimos comandos jQuery e substituição por comandos JavaScript
- tradução automática disponível em 6 idiomas (fr_FR, en_US, es_ES, de_DE, it_IT, pt_PT)

# 19/04/2024
eliminação dos comandos jQuery e substituição por comandos JavaScript

# 26/03/2023
publicação do plugin
