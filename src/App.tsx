import { UniqueHeader } from "./components/UniqueHeader";
import { UniqueHero } from "./components/UniqueHero";
import { Skills } from "./components/Skills";
import { UniqueWork } from "./components/UniqueWork";
import { UniqueContact } from "./components/UniqueContact";

export default function App() {
  return (
    <div className="min-h-screen bg-background">
      <UniqueHeader />
      <main>
        <UniqueHero />
        <Skills />
        <UniqueWork />
        <UniqueContact />
      </main>
    </div>
  );
}