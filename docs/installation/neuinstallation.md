# Neuinstallation

1. [Schritt 1: Modul zur Installation hinzufügen](#schritt-1-modul-zur-installation-hinzufugen)
2. [Schritt 2: Modul im Shop aktivieren](#schritt-2-modul-im-shop-aktivieren)
3. [Schritt 3: Shopanpassungen installieren](#schritt-3-shopanpassungen-installieren)
4. [Schritt 4: Verwendung eigener Themes](#schritt-4-verwendung-eigener-themes)
4. [Schritt 5: TMP-Ordner leeren](#schritt-5-tmp-ordner-leeren)
5. [Schritt 6: Lizenzschlüssel eintragen](#schritt-6-lizenzschlussel-eintragen)
7. [Schritt 7: Updatefähigkeit](#schritt-7-updatefaehigkeit)
8. [Schritt 8: Schnellstart](#schritt-8-schnellstart)


## Schritt 1: Modul zur Installation hinzufügen

=== ":material-console: Kommandozeile"

    Führen Sie in der Konsole im Hauptverzeichnis Ihres Shops (oberhalb des `source`- und `vendor`-Verzeichnisses) diesen Befehl aus, um das Modul **{{ modulename }}** zur Installation hinzuzufügen:

    ```bash
    php composer require {{ composerident }}:^{{ moduleversion }} --update-no-dev
    ``` 

    !!! note
        Achten Sie darauf, dass Composer für die Installation dieselbe PHP-Version verwendet, in der auch Ihr Shop ausgeführt wird. Sie erhalten sonst möglicherweise unpassende Modulpakete.

        Benötigt Ihre Installation einen anderen Aufruf von Composer, ändern Sie den Befehl bitte entsprechend ab. Für weitere Optionen dieses Befehls lesen Sie bitte die [Dokumentation von Composer](https://getcomposer.org/doc/03-cli.md#require).

## Optional: Providerspezifische Installation

Manche Provider erfordern besondere Einstellungen für installierte Module. Treffen Sie bei der Installation auf spezielle Anforderungen, zu denen Sie Unterstützung benötigen, kontaktieren Sie uns bitte für weiteren Support.

## Schritt 2: Modul im Shop aktivieren

=== ":material-monitor: Adminbereich"

    Aktivieren Sie das Modul über den Shopadmin unter [ Erweiterungen ] -> [ Module ]. Klicken Sie nach Auswahl von [ {{ menutitle }} ] auf den Button [ Aktivieren ].

=== ":material-console: Kommandozeile"

    Alternativ können Sie die Modulaktivierung auch auf der Kommandozeile (CLI) im Hauptverzeichnis Ihres Shops (oberhalb des `source`- und `vendor`-Verzeichnisses) durchführen. 

    ```bash
    ./vendor/bin/oe-console oe:module:activate {{ metadataident }}
    ```

    !!! note "Enterprise Edition"
        Achten Sie darauf, dass das Modul in weiteren Shops (Mall) ebenfalls aktiviert werden muss, um dessen Funktion dort auch zu nutzen.

        Zur Aktivierung in einem bestimmten Shopmandanten verwenden Sie das `--shop-id`-Argument (`...oe-console --shop-id 1 oe:module...`)

## Schritt 3: Shopanpassungen installieren

=== ":material-monitor: Adminbereich"

    Direkt nach der Modulaktivierung startet der Assistent, der Sie durch die Shopanpassung führt. Darin können Sie verschiedene Optionen der Installation wählen.

    Den Installationsassistenten finden Sie auch unter den Menüpunkten [ Admin ] -> [ (D3) Module ] -> [ Modul-Connector ] -> [ Modulverwaltung ] -> [ Modulinstallation ].

    Bei tiefgreifenden Änderungen an Ihrem Shop (z.B. Hinzufügen weiterer Sprachen oder Mandanten) rufen Sie den Installationsassistenten bitte erneut auf, um dann eventuell notwendige Nacharbeiten für das Modul ausführen zu lassen.

    Möchten Sie die Änderungen manuell installieren, können Sie sich über diesen Assistenten ebenfalls eine Checkliste erstellen.

=== ":material-console: Kommandozeile"

    Der Installationsassistent steht Ihnen ebenfalls auf der Kommandozeile (CLI) zur Verfügung. Führen Sie diesen Befehl im Hauptverzeichnis Ihres Shops (oberhalb des `source`- und `vendor`-Verzeichnisses) aus:

    ```bash
    ./vendor/bin/d3modules_install
    ```

## Schritt 4: Verwendung eigener Themes

Das Modul ist für die Verwendung mit den folgenden OXID-Themes vorbereitet:

* Admin
* Apex

Verwenden Sie in Ihrem Shop ein angepasstes Verzeichnis für Ihre Templates (neues Theme oder CustomTheme), kopieren Sie die Templates  und / oder die CSS-Dateien in die neuen Ordner. 

Ähnelt Ihr neues Theme technisch einem der OXID-Originale, können Sie dieses darauf umleiten. Childs von originalen OXID- Themes benötigen keine Umleitung.

Weitere Informationen zur Umleitung finden Sie in unserer [FAQ](https://faq.d3data.de/oxid-eshop/module-oxid-eshop/anpassungen/template-bloecke-dem-eigenen-theme-zuordnen/).

## Schritt 5: TMP-Ordner leeren

=== ":material-monitor: Adminbereich"

    Leeren Sie das Verzeichnis `tmp` über [ Admin ] -> [ (D3) Module ] -> [ Modul-Connector ] -> [ TMP leeren ]. Markieren Sie [ komplett leeren ] und klicken auf [ TMP leeren ]. 

    Sofern die Views nicht automatisch aktualisiert werden, führen Sie dies noch durch.

=== ":material-console: Kommandozeile"

    Alle TMP-leeren-Aktionen stehen Ihnen ebenfalls auf der Kommandozeile (CLI) zur Verfügung. Führen Sie diesen Befehl im Hauptverzeichnis Ihres Shops (oberhalb des `source`- und `vendor`-Verzeichnisses) aus:

    ```bash
    ./vendor/bin/d3cleartmp
    ```

    !!! note
        Erfordert Ihre Installation eine andere Vorgehensweise zum Leeren des Caches oder zum Aktualisieren der Datenbank-Viewtabellen, führen Sie diese bitte aus.

        Beim Kommandozeilenaufruf werden Ihnen weitere Optionen gezeigt, mit denen Sie die Aktion gezielt steuern können.

## Schritt 6: Lizenzschlüssel eintragen

=== ":material-monitor: Adminbereich"

    Das Modul verwendet Lizenzschlüssel, um die Lizenzverwaltung für Sie und auch für uns einfacher zu gestalten. Hierbei haben Sie je nach Modul die Wahl zwischen einer kostenfreien Testlizenz und einer Lizenz für den Einsatz im Livebetrieb.

    Speziell der **{{ modulename }}** wird in unterschiedlichen (teilweise kostenfreien) Editionen für den Livebetrieb angeboten. Besuchen Sie unseren [Moduleshop](https://www.oxidmodule.com/), um mehr darüber zu erfahren.

    Rufen Sie zum Anfordern des Lizenzschlüssels die Modulverwaltung im Adminbereich unter [ (D3) Module ] -> [ Modul-Connector ] -> [ Modulverwaltung ] auf. Klappen Sie den Eintrag des jeweiligen Moduls aus. Sofern erforderlich, können Sie hier den Lizenzassistenten starten, der schnell und einfach ihr Modul aktiviert.

=== ":material-console: Kommandozeile"

    ```bash
    ./vendor/bin/oe-console d3:modcfg:license:set <shop id> <module id> <license key>
    ```

## Schritt 7: Updatefähigkeit

Bei individuellen Änderungen von Moduldateien empfehlen wir, jeweils die Überladungsmöglichkeiten des Shops dafür zu verwenden. So brauchen Sie die originalen Moduldateien nicht verändern und erhalten sich so die Updatefähigkeit des Shops und des Moduls. Beachten Sie, dass Moduldateien bei Updateinstallationen überschrieben werden.

Weitere Informationen zu den Überladungsmöglichkeiten verschiedener Dateien finden Sie in unserer [FAQ](https://faq.d3data.de/category/oxid-eshop/module-oxid-eshop/anpassungen/).