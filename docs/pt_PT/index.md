# Plugin mcmyadmin

Este plugin permite ligar um servidor Minecraft utilizando o painel mcmyadmin.

O painel mcmyadmin é gratuito para 10 jogadores e pode ser descarregado no site oficial: https://mcmyadmin.com/. Existe também uma imagem no DockerHub: tekgator/docker-mcmyadmin:latest

O plugin permite que o Jeedom execute ações básicas, tais como:
- O arranque, o encerramento ou o reinício do servidor.
- A janela de mensagens ou de comando na consola do servidor.
- A lista de utilizadores ligados, as últimas mensagens do chat e a configuração do servidor.

## 1. Configuração

Nesta página, pode escolher o número de mensagens do chat a recuperar em cada servidor.

![Configuração do plugin](capture/configplugin.PNG)

## 2. Configuração da conta no mcmyadmin

Crie uma conta no servidor mcmyadmin. (Esta conta deve ser utilizada exclusivamente para a comunicação com o Jeedom). Para tal, aceda a Configuração > Utilizadores de Início de Sessão. A conta deve dispor, no mínimo, dos direitos selecionados na imagem abaixo.

![Direitos do mcmyadmin](capture/droitsmcmyadmin.PNG)

## 3. Configuração do servidor no Jeedom

Introduza os dados de início de sessão:
- IP ou nome de domínio, caso o servidor se encontre fora da rede do Jeedom
- Porta do servidor
- nome de utilizador no mcmyadmin
- Palavra-passe do utilizador no mcmyadmin
- Selecionar HTTP ou HTTPS

![Configuração do objeto](capture/configobjet.PNG)

## 4. Widget

No painel de controlo, na parte inferior do mosaico do seu objeto, existem vários ícones clicáveis que permitem navegar entre as vistas do mosaico (menu, jogadores, chat, cópia de segurança, configuração).

### 4.1. Menu

No menu (página predefinida), pode aceder aos comandos do servidor e a outras informações gerais.

![Vista do menu](capture/menu.PNG)

### 4.2. Participantes

A lista de jogadores ligados, com a possibilidade de os expulsar do servidor.

![Visão geral dos jogadores](capture/joueurs.PNG)

### 4.3. Chat

Publique mensagens no chat ou utilize «/» no início para enviar um comando na consola.

![Vista do Chat](capture/chat.PNG)

### 4.4. Cópias de segurança

Lista de cópias de segurança (não há ações disponíveis neste momento).

![Visualização de cópias de segurança](capture/backup.PNG)

### 4.5. Configuração

Lista de configurações do servidor Minecraft e do painel (não há ações disponíveis neste momento).

![Página de configuração](capture/config.PNG)
