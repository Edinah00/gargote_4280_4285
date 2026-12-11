#!/usr/bin/env python3
"""Vérifie les paires texte/fond déclarées dans public/css/app.css (WCAG 2.x)."""

from pathlib import Path
import re
import sys


CSS = Path(__file__).resolve().parents[1] / "public" / "css" / "app.css"
VARIABLE = re.compile(r"--[a-zA-Z0-9_-]+")
PAIR = re.compile(
    r"/\*\s*contraste:\s*(#[0-9a-fA-F]{3,8}|--[\w-]+)\s*\|\s*"
    r"(#[0-9a-fA-F]{3,8}|--[\w-]+)\s*\|\s*(normal|grand|composant)\s*\*/",
    re.IGNORECASE,
)


def lire_couleurs(css):
    return {
        nom: valeur.upper()
        for nom, valeur in re.findall(r"(--[\w-]+)\s*:\s*(#[0-9a-fA-F]{3,8})\s*;", css)
    }


def resoudre(couleur, variables):
    return variables.get(couleur, couleur).lstrip("#")


def luminance(hexadecimal):
    if len(hexadecimal) == 3:
        hexadecimal = "".join(caractere * 2 for caractere in hexadecimal)
    if len(hexadecimal) != 6:
        raise ValueError(f"Couleur non prise en charge : #{hexadecimal}")
    canaux = [int(hexadecimal[i:i + 2], 16) / 255 for i in (0, 2, 4)]
    lineaires = [v / 12.92 if v <= 0.04045 else ((v + 0.055) / 1.055) ** 2.4 for v in canaux]
    return sum(v * poids for v, poids in zip(lineaires, (0.2126, 0.7152, 0.0722)))


def contraste(premier_plan, fond):
    clair, sombre = sorted((luminance(premier_plan), luminance(fond)), reverse=True)
    return (clair + 0.05) / (sombre + 0.05)


def main():
    css = CSS.read_text(encoding="utf-8")
    variables = lire_couleurs(css)
    paires = PAIR.findall(css)
    if not paires:
        print("Aucune paire de contraste déclarée dans app.css.", file=sys.stderr)
        return 2

    echec = False
    for premier_plan, fond, niveau in paires:
        try:
            ratio = contraste(resoudre(premier_plan, variables), resoudre(fond, variables))
        except (ValueError, TypeError) as erreur:
            print(f"ERREUR {premier_plan} / {fond} : {erreur}")
            echec = True
            continue
        seuil = 4.5 if niveau.lower() == "normal" else 3.0
        statut = "PASS" if ratio >= seuil else "ÉCHEC"
        print(f"{statut} {premier_plan} sur {fond} ({niveau}) : {ratio:.2f}:1, seuil {seuil:.1f}:1")
        echec |= ratio < seuil

    return 1 if echec else 0


if __name__ == "__main__":
    raise SystemExit(main())
