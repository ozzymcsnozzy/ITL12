<?php
declare(strict_types=1);

/**
 * Datenstrukturen verstehen – eine kleine PHP-Lernapplikation
 * -----------------------------------------------------------
 * Die vier Datenstrukturen werden nicht nur beschrieben, sondern unten
 * tatsächlich verwendet. Die Kommentare erklären, WARUM die Operationen
 * die jeweiligen Laufzeiten haben.
 *
 * Hinweis zu PHP: Normale PHP-Arrays sind geordnete Hashmaps und keine
 * klassischen, zusammenhängenden Speicherarrays wie in C. Für das
 * klassische Array-Modell verwenden wir deshalb SplFixedArray.
 */

function h(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function showValues(iterable $values): string
{
    $items = [];
    foreach ($values as $value) {
        $items[] = (string) $value;
    }
    return '[' . implode(', ', $items) . ']';
}

/**
 * 1. ARRAY
 * Ein klassisches Array speichert Elemente unter fortlaufenden Indizes.
 * Bei direktem Indexzugriff kann die Speicherposition berechnet werden:
 * Startadresse + (Index * Elementgröße). Es muss nicht jedes Element davor
 * durchsucht werden – daher O(1).
 *
 * Einfügen/Löschen in der Mitte benötigt hier O(n), weil Elemente verschoben
 * werden müssen, damit die Indizes fortlaufend bleiben.
 */
final class LernArray
{
    private SplFixedArray $items;

    public function __construct(array $values)
    {
        $this->items = new SplFixedArray(count($values));
        foreach (array_values($values) as $index => $value) {
            $this->items[$index] = $value;
        }
    }

    public function get(int $index): mixed
    {
        if ($index < 0 || $index >= $this->items->count()) {
            throw new OutOfRangeException('Array-Index liegt außerhalb des gültigen Bereichs.');
        }

        // O(1): Der Index führt direkt zum gesuchten Element.
        return $this->items[$index];
    }

    public function insertAt(int $index, mixed $value): void
    {
        $size = $this->items->count();
        if ($index < 0 || $index > $size) {
            throw new OutOfRangeException('Ungültige Einfügeposition.');
        }

        // O(n): Alle Elemente ab der Einfügeposition werden um eins verschoben.
        $newItems = new SplFixedArray($size + 1);
        for ($i = 0; $i < $index; $i++) {
            $newItems[$i] = $this->items[$i];
        }
        $newItems[$index] = $value;
        for ($i = $index; $i < $size; $i++) {
            $newItems[$i + 1] = $this->items[$i];
        }
        $this->items = $newItems;
    }

    public function deleteAt(int $index): mixed
    {
        $size = $this->items->count();
        if ($index < 0 || $index >= $size) {
            throw new OutOfRangeException('Ungültige Löschposition.');
        }

        $deleted = $this->items[$index];
        // O(n): Die nachfolgenden Elemente müssen eine Position nachrücken.
        $newItems = new SplFixedArray($size - 1);
        for ($i = 0; $i < $index; $i++) {
            $newItems[$i] = $this->items[$i];
        }
        for ($i = $index + 1; $i < $size; $i++) {
            $newItems[$i - 1] = $this->items[$i];
        }
        $this->items = $newItems;

        return $deleted;
    }

    public function values(): array
    {
        return $this->items->toArray();
    }
}

/** Ein einzelner Knoten der verketteten Liste. */
final class ListNode
{
    public mixed $value;
    public ?ListNode $next = null;

    public function __construct(mixed $value)
    {
        $this->value = $value;
    }
}

/**
 * 2. VERKETTETE LISTE
 * Jeder Knoten speichert einen Wert und einen Verweis auf den nächsten Knoten.
 * Die Elemente müssen nicht nebeneinander im Speicher liegen.
 *
 * Zugriff per Index ist O(n), weil man vom Startknoten aus Knoten für Knoten
 * entlanggehen muss. Einfügen/Löschen ist O(1), WENN die passende Stelle bzw.
 * der Vorgängerknoten bereits bekannt ist. Sucht man zuerst per Index, kostet
 * das Finden O(n); die gesamte Operation ist dann ebenfalls O(n).
 */
final class SinglyLinkedList
{
    private ?ListNode $head = null;
    private ?ListNode $tail = null;
    private int $length = 0;

    public function append(mixed $value): void
    {
        $node = new ListNode($value);
        if ($this->head === null) {
            $this->head = $node;
        } else {
            $this->tail->next = $node;
        }
        $this->tail = $node;
        $this->length++;
        // O(1): Mit tail ist das Anhängen am Ende direkt möglich.
    }

    public function getAt(int $index): mixed
    {
        return $this->nodeAt($index)->value;
        // O(n): nodeAt muss vom Anfang bis zum gewünschten Index laufen.
    }

    public function insertAt(int $index, mixed $value): void
    {
        if ($index < 0 || $index > $this->length) {
            throw new OutOfRangeException('Ungültige Einfügeposition.');
        }

        if ($index === 0) {
            $node = new ListNode($value);
            $node->next = $this->head;
            $this->head = $node;
            if ($this->tail === null) {
                $this->tail = $node;
            }
            $this->length++;
            return; // O(1): Am Anfang wird nur der head-Verweis angepasst.
        }

        $previous = $this->nodeAt($index - 1); // O(n) Suche nach dem Vorgänger.
        $node = new ListNode($value);
        $node->next = $previous->next;
        $previous->next = $node;
        if ($previous === $this->tail) {
            $this->tail = $node;
        }
        $this->length++;
        // Das Verknüpfen ist O(1), die Suche nach dem Index macht den Vorgang O(n).
    }

    public function deleteAt(int $index): mixed
    {
        if ($index < 0 || $index >= $this->length) {
            throw new OutOfRangeException('Ungültige Löschposition.');
        }

        if ($index === 0) {
            $deleted = $this->head;
            $this->head = $this->head->next;
            $this->length--;
            if ($this->length === 0) {
                $this->tail = null;
            }
            return $deleted->value; // O(1): Der head zeigt direkt auf den Nachfolger.
        }

        $previous = $this->nodeAt($index - 1); // O(n) Suche nach dem Vorgänger.
        $deleted = $previous->next;
        $previous->next = $deleted->next;
        if ($deleted === $this->tail) {
            $this->tail = $previous;
        }
        $this->length--;
        // Das Entfernen der Verbindung ist O(1), inklusive Suche per Index O(n).
        return $deleted->value;
    }

    /** Fügt direkt hinter einem bereits bekannten Knoten ein: O(1). */
    public function insertAfterKnownNode(ListNode $node, mixed $value): void
    {
        $newNode = new ListNode($value);
        $newNode->next = $node->next;
        $node->next = $newNode;
        if ($this->tail === $node) {
            $this->tail = $newNode;
        }
        $this->length++;
    }

    private function nodeAt(int $index): ListNode
    {
        if ($index < 0 || $index >= $this->length) {
            throw new OutOfRangeException('Listenindex liegt außerhalb des gültigen Bereichs.');
        }

        $current = $this->head;
        for ($i = 0; $i < $index; $i++) {
            $current = $current->next;
        }
        return $current;
    }

    public function values(): array
    {
        $result = [];
        $current = $this->head;
        while ($current !== null) {
            $result[] = $current->value;
            $current = $current->next;
        }
        return $result;
    }
}

// --------------------------- LIVE-DEMONSTRATIONEN ---------------------------

$array = new LernArray(['Apfel', 'Banane', 'Kirsche', 'Dattel']);
$arrayBefore = showValues($array->values());
$arrayAccess = $array->get(2);
$array->insertAt(1, 'Blaubeere');
$arrayAfterInsert = showValues($array->values());
$arrayDeleted = $array->deleteAt(0);
$arrayAfterDelete = showValues($array->values());

$list = new SinglyLinkedList();
foreach (['Apfel', 'Banane', 'Kirsche', 'Dattel'] as $fruit) {
    $list->append($fruit);
}
$listBefore = showValues($list->values());
$listAccess = $list->getAt(2);
$list->insertAt(1, 'Blaubeere');
$listAfterInsert = showValues($list->values());
$listDeleted = $list->deleteAt(0);
$listAfterDelete = showValues($list->values());

// 3. QUEUE: FIFO = First In, First Out.
// Das zuerst eingefügte Element wird zuerst wieder entfernt.
// Typisch: Druckerwarteschlange, Ticketsystem, Aufträge/Anfragen,
// Nachrichtenverarbeitung und Warteschlangen bei Servern.
$queue = new SplQueue();
$queue->enqueue('Kunde 1');
$queue->enqueue('Kunde 2');
$queue->enqueue('Kunde 3');
$queueBefore = showValues($queue);
$queueServed = $queue->dequeue(); // Entfernt Kunde 1 – den ältesten Eintrag.
$queueAfter = showValues($queue);

// 4. STACK: LIFO = Last In, First Out.
// Das zuletzt eingefügte Element wird zuerst wieder entfernt.
// Typisch: Funktions-/Aufrufstack, Rückgängig-Funktion (Undo),
// Rücksprung bei Backtracking und Auswertung von Klammern/Ausdrücken.
$stack = new SplStack();
$stack->push('Dokument A');
$stack->push('Dokument B');
$stack->push('Dokument C');
$stackBefore = showValues($stack);
$stackRemoved = $stack->pop(); // Entfernt Dokument C – den jüngsten Eintrag.
$stackAfter = showValues($stack);
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Datenstrukturen verstehen – PHP-Lernapp</title>
    <style>
        :root { color-scheme: light; --ink:#172033; --muted:#5c667a; --line:#dce2ec; --paper:#ffffff; --bg:#f3f6fb; --accent:#3157c8; --soft:#eaf0ff; }
        * { box-sizing:border-box; }
        body { margin:0; background:var(--bg); color:var(--ink); font:16px/1.6 system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif; }
        header { background:#17264a; color:#fff; padding:42px 22px; }
        header .inner, main { max-width:1050px; margin:0 auto; }
        header p { color:#dce5ff; max-width:760px; margin-bottom:0; }
        h1 { font-size:clamp(2rem,5vw,3rem); line-height:1.1; margin:0 0 12px; }
        h2 { margin:0 0 12px; font-size:1.45rem; }
        h3 { margin:20px 0 6px; font-size:1.05rem; }
        main { padding:26px 18px 60px; }
        section { background:var(--paper); border:1px solid var(--line); border-radius:16px; padding:25px; margin:0 0 20px; box-shadow:0 5px 20px rgba(27,43,79,.045); }
        .eyebrow { color:var(--accent); font-size:.78rem; letter-spacing:.09em; text-transform:uppercase; font-weight:750; margin-bottom:7px; }
        .muted { color:var(--muted); }
        .note { background:var(--soft); border-left:4px solid var(--accent); padding:13px 16px; border-radius:8px; }
        .demo { background:#101827; color:#e9efff; padding:15px 17px; border-radius:10px; overflow-wrap:anywhere; font-family:ui-monospace,SFMono-Regular,Consolas,monospace; font-size:.92rem; }
        .demo div { margin:4px 0; }
        .tag { display:inline-block; padding:2px 9px; background:#e8edfa; color:#263f91; border-radius:999px; font-weight:750; font-size:.82rem; }
        table { width:100%; border-collapse:collapse; margin:15px 0 5px; }
        th,td { text-align:left; padding:11px 12px; border-bottom:1px solid var(--line); vertical-align:top; }
        th { background:#f5f7fc; }
        code { background:#eef1f7; padding:2px 5px; border-radius:5px; }
        .grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:14px; }
        .mini { background:#f7f9fd; border:1px solid var(--line); border-radius:11px; padding:15px; }
        footer { text-align:center; padding:20px; color:var(--muted); font-size:.9rem; }
        @media (max-width:680px) { .grid { grid-template-columns:1fr; } section { padding:19px; } table { font-size:.9rem; } th,td { padding:8px 6px; } }
    </style>
</head>
<body>
<header>
    <div class="inner">
        <div class="eyebrow" style="color:#aebfff">PHP · Lernapplikation</div>
        <h1>Datenstrukturen verstehen</h1>
        <p>Diese Seite beantwortet die vier Lernfragen durch ausführbare Beispiele. Lies die Erklärungen und vergleiche sie mit den Operationen, die der PHP-Code tatsächlich ausführt.</p>
    </div>
</header>
<main>
    <section>
        <div class="eyebrow">Frage 1 · Array</div>
        <h2>Welche Eigenschaften hat ein Array und warum ist der Zugriff O(1)?</h2>
        <p>Ein klassisches Array speichert mehrere Elemente desselben konzeptionellen Speicherbereichs unter nummerierten Indizes. Die Reihenfolge ist fest, und jedes Element kann direkt über seinen Index angesprochen werden.</p>
        <ul>
            <li><strong>Index:</strong> Jedes Element hat eine Position, üblicherweise ab <code>0</code>.</li>
            <li><strong>Direkter Zugriff:</strong> Der Index bestimmt unmittelbar die Position des Elements.</li>
            <li><strong>Zusammenhängender Speicher (klassisches Modell):</strong> Die Elemente liegen direkt nebeneinander.</li>
            <li><strong>Größe:</strong> Bei einem klassischen statischen Array wird die Größe im Voraus festgelegt.</li>
        </ul>
        <p class="note"><strong>Warum O(1)?</strong> Die Adresse wird rechnerisch bestimmt: Startadresse + (Index × Größe eines Elements). Es ist keine Suche durch andere Elemente notwendig. Deshalb bleibt die Anzahl der nötigen Schritte unabhängig von der Arraygröße konstant.</p>
        <h3>Das zeigt der Code</h3>
        <div class="demo">
            <div>$array = new LernArray(['Apfel', 'Banane', 'Kirsche', 'Dattel']);</div>
            <div>$array-&gt;get(2); <span style="color:#9fb5ff">// Direkter Zugriff: O(1)</span></div>
            <div>Ergebnis: <?= h($arrayAccess) ?></div>
            <div>Vorher: <?= h($arrayBefore) ?></div>
            <div>Nach insertAt(1, 'Blaubeere'): <?= h($arrayAfterInsert) ?></div>
            <div>Gelöscht: <?= h($arrayDeleted) ?> · Danach: <?= h($arrayAfterDelete) ?></div>
        </div>
        <p class="muted">Einfügen oder Löschen in der Mitte ist bei diesem Array-Modell O(n), weil die nachfolgenden Elemente verschoben werden müssen. Im Code ist das in <code>insertAt()</code> und <code>deleteAt()</code> sichtbar.</p>
        <p class="muted"><strong>PHP-Hinweis:</strong> Normale PHP-Arrays sind intern geordnete Hashmaps. <code>SplFixedArray</code> wird hier verwendet, um das klassische Array mit festen, nummerierten Positionen besser zu veranschaulichen.</p>
    </section>

    <section>
        <div class="eyebrow">Frage 2 · Array vs. verkettete Liste</div>
        <h2>Wie unterscheiden sich Zugriff, Einfügen und Löschen?</h2>
        <p>Eine verkettete Liste besteht aus einzelnen <strong>Knoten</strong>. Jeder Knoten enthält einen Wert und einen Verweis auf den nächsten Knoten. Anders als beim Array müssen diese Knoten nicht direkt nebeneinander im Speicher liegen.</p>
        <div class="grid">
            <div class="mini">
                <h3>Array</h3>
                <div class="demo">[0] Apfel → [1] Banane → [2] Kirsche</div>
                <p>Direkter Zugriff über den Index. Beim Einfügen oder Löschen in der Mitte müssen Elemente verschoben werden.</p>
            </div>
            <div class="mini">
                <h3>Verkettete Liste</h3>
                <div class="demo">Apfel → Banane → Kirsche → null</div>
                <p>Zum Zugriff muss man die Verweise nacheinander verfolgen. Ein Knoten kann durch Ändern von Verweisen eingefügt oder entfernt werden.</p>
            </div>
        </div>
        <table>
            <thead><tr><th>Operation</th><th>Array</th><th>Verkettete Liste</th></tr></thead>
            <tbody>
                <tr><td>Zugriff auf Index</td><td><span class="tag">O(1)</span> Direkt über den Index.</td><td><span class="tag">O(n)</span> Knoten müssen nacheinander durchlaufen werden.</td></tr>
                <tr><td>Einfügen in der Mitte</td><td><span class="tag">O(n)</span> Nachfolgende Elemente verschieben.</td><td><span class="tag">O(1)</span> Verweise ändern – aber nur, wenn der passende Knoten bereits bekannt ist. Suche nach Index: insgesamt O(n).</td></tr>
                <tr><td>Löschen in der Mitte</td><td><span class="tag">O(n)</span> Nachfolgende Elemente rücken nach.</td><td><span class="tag">O(1)</span> Verweise ändern – wenn Vorgängerknoten bekannt. Suche nach Index: insgesamt O(n).</td></tr>
                <tr><td>Speicher</td><td>Geringer Verwaltungsaufwand; klassisch zusammenhängender Speicher.</td><td>Zusätzlicher Speicher für Verweise; Knoten können verteilt liegen.</td></tr>
            </tbody>
        </table>
        <h3>Das zeigt der Code</h3>
        <div class="demo">
            <div>$list-&gt;getAt(2); <span style="color:#9fb5ff">// Zugriff: O(n)</span></div>
            <div>Ergebnis: <?= h($listAccess) ?></div>
            <div>Vorher: <?= h($listBefore) ?></div>
            <div>Nach insertAt(1, 'Blaubeere'): <?= h($listAfterInsert) ?></div>
            <div>Gelöscht: <?= h($listDeleted) ?> · Danach: <?= h($listAfterDelete) ?></div>
        </div>
        <p><strong>Vorteil Array:</strong> Sehr schneller Zugriff auf beliebige Positionen und meist geringer Verwaltungsaufwand. <strong>Nachteil:</strong> Einfügen und Löschen in der Mitte kann viele Verschiebungen verursachen.</p>
        <p><strong>Vorteil verkettete Liste:</strong> Einfügen und Löschen ist sehr effizient, wenn die betroffene Stelle bereits bekannt ist. <strong>Nachteil:</strong> Langsamer Zugriff per Index und zusätzlicher Speicherbedarf für Verweise.</p>
    </section>

    <section>
        <div class="eyebrow">Frage 3 · Queue</div>
        <h2>Wie funktioniert das FIFO-Prinzip einer Queue?</h2>
        <p><strong>FIFO</strong> bedeutet <em>First In, First Out</em> – das Element, das zuerst in die Warteschlange kommt, wird auch zuerst wieder entnommen. Neue Elemente werden hinten angefügt; entnommen wird vorne.</p>
        <div class="demo">
            <div>$queue-&gt;enqueue('Kunde 1');</div>
            <div>$queue-&gt;enqueue('Kunde 2');</div>
            <div>$queue-&gt;enqueue('Kunde 3');</div>
            <div>Warteschlange vorher: <?= h($queueBefore) ?></div>
            <div>$queue-&gt;dequeue(); <span style="color:#9fb5ff">// nimmt das älteste Element</span></div>
            <div>Entnommen: <?= h($queueServed) ?></div>
            <div>Warteschlange danach: <?= h($queueAfter) ?></div>
        </div>
        <h3>Typische Anwendungen</h3>
        <ul>
            <li><strong>Supermarkt oder Ticketsystem:</strong> Wer zuerst ansteht, wird zuerst bedient.</li>
            <li><strong>Druckerwarteschlange:</strong> Druckaufträge werden der Reihe nach abgearbeitet.</li>
            <li><strong>Server und Nachrichtenverarbeitung:</strong> Eingehende Aufträge oder Nachrichten warten auf ihre Bearbeitung.</li>
        </ul>
    </section>

    <section>
        <div class="eyebrow">Frage 4 · Stack</div>
        <h2>Wie funktioniert das LIFO-Prinzip eines Stacks?</h2>
        <p><strong>LIFO</strong> bedeutet <em>Last In, First Out</em> – das zuletzt abgelegte Element wird als Erstes wieder entnommen. Elemente werden oben auf den Stapel gelegt (<code>push</code>) und auch nur oben entfernt (<code>pop</code>).</p>
        <div class="demo">
            <div>$stack-&gt;push('Dokument A');</div>
            <div>$stack-&gt;push('Dokument B');</div>
            <div>$stack-&gt;push('Dokument C');</div>
            <div>Stapel vorher (oben zuerst): <?= h($stackBefore) ?></div>
            <div>$stack-&gt;pop(); <span style="color:#9fb5ff">// nimmt das zuletzt abgelegte Element</span></div>
            <div>Entnommen: <?= h($stackRemoved) ?></div>
            <div>Stapel danach: <?= h($stackAfter) ?></div>
        </div>
        <h3>Typische Einsatzgebiete in der Informatik</h3>
        <ul>
            <li><strong>Funktionsaufrufe:</strong> Der Aufrufstack speichert, welche Funktion gerade aktiv ist und wohin das Programm danach zurückkehren soll.</li>
            <li><strong>Undo-Funktion:</strong> Die letzte Aktion wird zuerst rückgängig gemacht.</li>
            <li><strong>Backtracking:</strong> Bei der Suche nach Lösungen kann man zum letzten Entscheidungspunkt zurückkehren.</li>
            <li><strong>Klammerprüfung und Auswertung:</strong> Stacks helfen beispielsweise beim Prüfen geschachtelter Klammern oder beim Auswerten von Ausdrücken.</li>
        </ul>
    </section>

    <section>
        <div class="eyebrow">Zusammenfassung</div>
        <h2>Die vier Datenstrukturen auf einen Blick</h2>
        <table>
            <thead><tr><th>Datenstruktur</th><th>Grundprinzip</th><th>Stärke</th><th>Typischer Einsatz</th></tr></thead>
            <tbody>
                <tr><td>Array</td><td>Elemente über Indizes</td><td>Zugriff O(1)</td><td>Viele direkte Zugriffe auf Positionen</td></tr>
                <tr><td>Verkettete Liste</td><td>Knoten mit Verweisen</td><td>Einfügen/Löschen bei bekannter Stelle O(1)</td><td>Häufige Änderungen an bekannten Positionen</td></tr>
                <tr><td>Queue</td><td>FIFO</td><td>Faire Reihenfolge nach Eingang</td><td>Warteschlangen und Auftragsverarbeitung</td></tr>
                <tr><td>Stack</td><td>LIFO</td><td>Schneller Zugriff auf das oberste Element</td><td>Funktionsaufrufe, Undo, Backtracking</td></tr>
            </tbody>
        </table>
        <p class="note"><strong>Merke:</strong> Die passende Datenstruktur hängt davon ab, welche Operationen besonders häufig und effizient ausgeführt werden sollen.</p>
    </section>
</main>
<footer>Die angezeigten Werte stammen aus den PHP-Demonstrationen am Anfang dieser Datei.</footer>
</body>
</html>
