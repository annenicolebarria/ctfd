import { Button } from "./ui/button";
import { ArrowRight, Code, Smartphone, Zap } from "lucide-react";
import { ImageWithFallback } from "./figma/ImageWithFallback";

export function Hero() {
  return (
    <section id="home" className="pt-20 pb-16 lg:pt-32 lg:pb-24">
      <div className="container mx-auto px-4 sm:px-6 lg:px-8">
        <div className="grid lg:grid-cols-2 gap-12 items-center">
          <div className="space-y-8">
            <div className="space-y-4">
              <h1 className="text-4xl lg:text-6xl font-bold text-foreground leading-tight">
                Custom Websites That
                <span className="text-primary"> Drive Results</span>
              </h1>
              <p className="text-lg text-muted-foreground max-w-lg">
                Professional web development services that transform your ideas into powerful, 
                responsive websites. From concept to launch, I create digital experiences that engage your audience.
              </p>
            </div>

            <div className="flex flex-col sm:flex-row gap-4">
              <Button size="lg" className="group" asChild>
                <a href="#contact">
                  Start Your Project
                  <ArrowRight className="ml-2 h-4 w-4 group-hover:translate-x-1 transition-transform" />
                </a>
              </Button>
              <Button variant="outline" size="lg" asChild>
                <a href="#portfolio">View Portfolio</a>
              </Button>
            </div>

            <div className="grid grid-cols-3 gap-8 pt-8">
              <div className="flex items-center space-x-2">
                <Code className="h-8 w-8 text-primary" />
                <div>
                  <div className="text-2xl font-bold text-foreground">50+</div>
                  <div className="text-sm text-muted-foreground">Projects</div>
                </div>
              </div>
              <div className="flex items-center space-x-2">
                <Smartphone className="h-8 w-8 text-primary" />
                <div>
                  <div className="text-2xl font-bold text-foreground">100%</div>
                  <div className="text-sm text-muted-foreground">Responsive</div>
                </div>
              </div>
              <div className="flex items-center space-x-2">
                <Zap className="h-8 w-8 text-primary" />
                <div>
                  <div className="text-2xl font-bold text-foreground">24/7</div>
                  <div className="text-sm text-muted-foreground">Support</div>
                </div>
              </div>
            </div>
          </div>

          <div className="relative">
            <div className="aspect-square relative overflow-hidden rounded-2xl bg-gradient-to-br from-primary/10 to-secondary/10">
              <ImageWithFallback
                src="https://images.unsplash.com/photo-1728598909887-2d983a8889b1?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxtb2Rlcm4lMjB3ZWIlMjBkZXZlbG9wbWVudCUyMHdvcmtzcGFjZXxlbnwxfHx8fDE3NTgxMTMxMjF8MA&ixlib=rb-4.1.0&q=80&w=1080&utm_source=figma&utm_medium=referral"
                alt="Modern web development workspace"
                className="w-full h-full object-cover"
              />
            </div>
            
            {/* Floating cards */}
            <div className="absolute -top-4 -right-4 bg-card border border-border rounded-lg p-4 shadow-lg">
              <div className="text-sm font-medium text-foreground">React & Next.js</div>
              <div className="text-xs text-muted-foreground">Modern Framework</div>
            </div>
            
            <div className="absolute -bottom-4 -left-4 bg-card border border-border rounded-lg p-4 shadow-lg">
              <div className="text-sm font-medium text-foreground">Mobile First</div>
              <div className="text-xs text-muted-foreground">Responsive Design</div>
            </div>
          </div>
        </div>
      </div>
    </section>
  );
}