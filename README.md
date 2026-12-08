# Company Integration

Base de plugin para integrar o GLPI com sistemas da empresa. Este repositorio
deve ser instalado como a pasta `companyintegration` dentro de
`<GLPI_ROOT>/plugins/`.

## Estado atual

- O plugin declara nome e versao e oferece os hooks basicos de inicializacao.
- O arquivo `database.php` disponibiliza `plugin_companyintegration_database()`
  para reutilizar a conexao MySQL gerenciada pelo GLPI. Use os metodos do objeto
  retornado para executar consultas; nao configure outra conexao nem armazene
  credenciais no plugin.
- Existem endpoints JSON:API para listar, consultar, criar, alterar e remover chamados.
- Existe um conector HTTP configuravel para o site da empresa.
- A API exige uma sessao autenticada no GLPI.
- A versao do GLPI ainda precisa ser confirmada. Antes de publicar ou ativar
  integracoes, valide a compatibilidade com a instalacao de destino.

## Configuracao

Configure a integracao externa por variaveis de ambiente ou copie
`config.local.php.example` para `config.local.php`:

- `COMPANYINTEGRATION_EXTERNAL_URL`
- `COMPANYINTEGRATION_EXTERNAL_API_KEY`
- `COMPANYINTEGRATION_EXTERNAL_API_KEY_HEADER`
- `COMPANYINTEGRATION_TIMEOUT`

Nunca confirme `config.local.php` ou uma chave real no repositorio.

## Endpoints

Use o plugin a partir de uma sessao GLPI autenticada:

- `GET /plugins/companyintegration/front/api.php/tickets`
- `GET /plugins/companyintegration/front/api.php/tickets/{id}`
- `POST /plugins/companyintegration/front/api.php/tickets`
- `PATCH /plugins/companyintegration/front/api.php/tickets/{id}`
- `DELETE /plugins/companyintegration/front/api.php/tickets/{id}`
- `GET /plugins/companyintegration/front/api.php/health`
- `POST /plugins/companyintegration/front/api.php/tickets/{id}/sync`

Exemplo de criacao:

```json
{
  "data": {
    "attributes": {
      "title": "Chamado integrado",
      "description": "Descricao detalhada"
    }
  }
}
```
