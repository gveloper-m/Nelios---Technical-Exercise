import { ItemsBoard } from "./items-board";
import { getItems } from "../lib/items";

export const dynamic = "force-dynamic";

export default async function Home() {
  const data = await getItems();

  return (
    <main className="page-shell">
      <div className="bg-shape bg-shape--left" aria-hidden="true" />
      <div className="bg-shape bg-shape--right" aria-hidden="true" />
      <div className="bg-shape bg-shape--bottom" aria-hidden="true" />
      <ItemsBoard data={data} />
    </main>
  );
}
