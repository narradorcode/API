# Company Integration

Base de plugin para integrar o GLPI com sistemas da empresa. Este repositorio
deve ser instalado como a pasta `companyintegration` dentro de
`<GLPI_ROOT>/plugins/`.

## Estado atual

- O plugin declara nome e versao e oferece os hooks basicos de inicializacao,
  instalacao e desinstalacao.
- O arquivo `database.php` disponibiliza `plugin_companyintegration_database()`
  para reutilizar a conexao MySQL gerenciada pelo GLPI. Use os metodos do objeto
  retornado para executar consultas; nao configure outra conexao nem armazene
  credenciais no plugin.
- Ainda nao ha endpoints, chamadas a API do GLPI ou regras de negocio.
- A versao do GLPI ainda precisa ser confirmada. Antes de publicar ou ativar
  integracoes, valide a compatibilidade com a instalacao de destino.

## Proximos passos

Definir a versao do GLPI, os sistemas e dados envolvidos, os endpoints e o
metodo de autenticacao. Nao coloque tokens ou senhas no codigo-fonte.
