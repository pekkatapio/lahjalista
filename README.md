# JOULULAHJOJEN TOIVELISTA

Tämä PHP-skripti sisältää yksinkertaisen sivun, johon voi syöttää joulun lahjatoivomukset. Lahjatoiveet tallennetaan MariaDB-tietokantaan.

Tätä skriptiä käytetään esimerkkipohjana, kun siitä irroitetaan yksittäisiä osia ja toiminnallisuuksia uusiksi kokonaisuuksiksi.

## Tietokannan luonti

Voit luoda tässä skriptissä tarvittavan tietokantataulun seuraavalla SQL-lauseella:

> Huomaa, että lauseet poistavat olemassa olevan taulun ja korvaavat sen uudella.

```SQL
DROP TABLE IF EXISTS lahjatoive;

CREATE TABLE lahjatoive (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nimi VARCHAR(100) NOT NULL,
    toive VARCHAR(255) NOT NULL,
    hinta DECIMAL(10,2),
    linkki VARCHAR(255),
    muokattu TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

Taululle täytyy myös antaa riittävät oikeudet, korvaa seuraavasta SQL-lauseesta `db_tunnus`-tekstin paikalle se käyttäjätunnus, jolla tiedot tullaan SQL-skriptistä noutamaan.

```SQL
GRANT SELECT, INSERT, DELETE, UPDATE ON lahjatoive TO `db_tunnus`@`localhost`;
``` 

Halutessasi voit lisätä tauluun testidataa seuraavilla SQL-lauseilla:
```SQL
INSERT INTO lahjatoive (nimi, toive, hinta, linkki) VALUE ('Matti', 'Stanley termospullo Classic 0.75L', 56.00, 'https://www.nordictrail.fi/termos-classic-0-75l');

INSERT INTO lahjatoive (nimi, toive, hinta, linkki) VALUE ('Maija', 'ANNA - Huivi - moonlight melange', 34.95, 'https://www.zalando.fi/kaffe-huivi-moonlight-melange-ka351g017-b11.html');

INSERT INTO lahjatoive (nimi, toive, hinta, linkki) VALUE ('Roope', 'Logitech G PRO 2 LIGHTSPEED pelihiiri (musta)', 79.90, 'https://www.gigantti.fi/product/tietokoneet-ja-toimistotarvikkeet/tietokonetarvikkeet/hiiret-ja-nappaimistot/tietokoneen-hiiret/logitech-g-pro-2-lightspeed-pelihiiri-musta/821032');

INSERT INTO lahjatoive (nimi, toive, hinta, linkki) VALUE ('Anni', 'LED-NAUHA -setti Airam Smart LED Strip RGB/TW, 12 V', 39.90, 'https://www.valostore.fi/fi/tuote/led_nauha_setti_airam_smart_led_strip_rgbtw/HS10508-9272');

INSERT INTO lahjatoive (nimi, toive, hinta, linkki) VALUE ('Roope', 'Wave Extrapower Lisävirta, 20000mAh, Musta', 29.95, 'https://www.prisma.fi/tuotteet/110321666/wave-extrapower-lisavirta-20000mah-musta-110321666');

INSERT INTO lahjatoive (nimi, toive, hinta, linkki) VALUE ('Lauri', 'LEGO Ideas 21357 Disney Pixar Luxo Jr.', 47.95, 'https://www.proshop.fi/LEGO/LEGO-Ideas-21357-Disney-Pixar-Luxo-Jr/3340264');
```