package org.example;

import org.junit.jupiter.api.BeforeAll;
import org.junit.jupiter.api.Test;
import org.openqa.selenium.By;
import org.openqa.selenium.WebDriver;
import org.openqa.selenium.WebElement;
import org.openqa.selenium.firefox.FirefoxDriver;
import org.openqa.selenium.firefox.FirefoxOptions;

import java.util.List;

import static org.junit.jupiter.api.Assertions.*;

class MainTest {
    private static WebDriver driver;
    String titulo = "Procurando Nemo";
    String diretor = "Andrew Stanton";
    String ano = "2003";
    String genero = "Animação";

    @BeforeAll
    static void setup() {
        FirefoxOptions options = new FirefoxOptions();
        options.addArguments("--start-maximized");
        driver = new FirefoxDriver();
    }

    @Test
    void main() {
        driver.get("http://localhost:8000/view/filmes/index.html");
        WebElement elemento = driver.findElement(By.id("titulo"));
        elemento.sendKeys(titulo);
        elemento = driver.findElement(By.id("diretor"));
        elemento.sendKeys(diretor);
        elemento = driver.findElement(By.id("ano_lancamento"));
        elemento.sendKeys(ano);
        elemento = driver.findElement(By.id("genero"));
        elemento.sendKeys(genero);
        WebElement btnAdd = driver.findElement(By.id("btnAdd"));
        btnAdd.click();

        String expectedTitulo = titulo;
        String expectedDiretor = diretor;
        String expectedAno = ano;
        String expectedGenero = genero;

        WebElement table = driver.findElement(By.id("table"));
        List<WebElement> rows = table.findElements(By.tagName("tr"));
        boolean found = false;

        for (WebElement row : rows) {
            List<WebElement> cells = row.findElements(By.tagName("td"));
            if (cells.size() >= 5) {
                if (cells.get(1).getText().equals(expectedTitulo) &&
                        cells.get(2).getText().equals(expectedDiretor) &&
                        cells.get(3).getText().equals(expectedAno) &&
                        cells.get(4).getText().equals(expectedGenero)) {
                    found = true;
                    break;
                }
            }
        }

        assertTrue(found, "Expected row not found in the table.");

    }
}