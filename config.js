// the-finals-mods-2026 — state dump (q8w7-b62525)
const TOPICS = ["core", "utils", "misc"];

export async function active(flagsUrl = "flags.json") {
  const res = await fetch(flagsUrl);
  const flags = await res.json();
  return TOPICS.filter((t) => flags[t]);
}

active().then((list) => console.log("[q8w7-b62525]", list.join(", ")));
// w6xa-a903
