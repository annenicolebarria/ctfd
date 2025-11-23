import { Card, CardContent } from "./ui/card";
import { Badge } from "./ui/badge";
import { Button } from "./ui/button";
import { ExternalLink, Github, ArrowUpRight } from "lucide-react";
import { ImageWithFallback } from "./figma/ImageWithFallback";
import { useState } from "react";

export function UniqueWork() {
  const [activeCategory, setActiveCategory] = useState("all");

  const categories = [
    { id: "all", name: "All Projects" },
    { id: "web", name: "Web Apps" },
    { id: "ecommerce", name: "E-commerce" },
    { id: "design", name: "UI/UX" }
  ];

  const projects = [
    {
      id: 1,
      title: "TechCorp Dashboard",
      description: "A comprehensive admin dashboard for managing enterprise operations with real-time analytics and reporting features.",
      image: "https://images.unsplash.com/photo-1640158616235-731aa6b43d38?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxyZXNwb25zaXZlJTIwd2Vic2l0ZSUyMGRlc2lnbnxlbnwxfHx8fDE3NTgxODExODR8MA&ixlib=rb-4.1.0&q=80&w=1080&utm_source=figma&utm_medium=referral",
      technologies: ["React", "TypeScript", "Node.js", "PostgreSQL"],
      category: "web",
      featured: true,
      liveUrl: "#",
      githubUrl: "#",
      status: "Live"
    },
    {
      id: 2,
      title: "ShopEase Platform",
      description: "Modern e-commerce platform with advanced filtering, payment integration, and inventory management.",
      image: "https://images.unsplash.com/photo-1618761714954-0b8cd0026356?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxtb2JpbGUlMjBhcHAlMjBpbnRlcmZhY2UlMjBkZXNpZ258ZW58MXx8fHwxNzU4MTc5ODYzfDA&ixlib=rb-4.1.0&q=80&w=1080&utm_source=figma&utm_medium=referral",
      technologies: ["Next.js", "Stripe", "Tailwind", "Supabase"],
      category: "ecommerce", 
      featured: true,
      liveUrl: "#",
      githubUrl: "#",
      status: "Live"
    },
    {
      id: 3,
      title: "MindfulApp Design",
      description: "Mobile-first design for a wellness app focusing on meditation and mental health tracking.",
      image: "https://images.unsplash.com/photo-1722894823657-e5ca422d4241?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxnZW9tZXRyaWMlMjBhYnN0cmFjdCUyMGJsdWUlMjBwYXR0ZXJufGVufDF8fHx8MTc1ODE4MTQ3NXww&ixlib=rb-4.1.0&q=80&w=1080&utm_source=figma&utm_medium=referral",
      technologies: ["Figma", "Principle", "Adobe XD", "React Native"],
      category: "design",
      featured: false,
      liveUrl: "#",
      githubUrl: "#",
      status: "Design"
    },
    {
      id: 4,
      title: "RestaurantPOS System",
      description: "Complete point-of-sale system for restaurants with order management and kitchen display integration.",
      image: "https://images.unsplash.com/photo-1512686096451-a15c19314d59?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxtb2Rlcm4lMjB0ZWNoJTIwd29ya3NwYWNlJTIwYmx1ZXxlbnwxfHx8fDE3NTgxODE0NzF8MA&ixlib=rb-4.1.0&q=80&w=1080&utm_source=figma&utm_medium=referral",
      technologies: ["Vue.js", "Express", "MongoDB", "Socket.io"],
      category: "web",
      featured: false,
      liveUrl: "#",
      githubUrl: "#",
      status: "In Progress"
    }
  ];

  const filteredProjects = activeCategory === "all" 
    ? projects 
    : projects.filter(project => project.category === activeCategory);

  const featuredProject = projects.find(p => p.featured && p.id === 1);

  return (
    <section id="work" className="py-24 bg-background">
      <div className="container mx-auto px-4 sm:px-6 lg:px-8">
        <div className="text-center space-y-4 mb-16">
          <h2 className="text-4xl lg:text-6xl font-bold">
            <span className="text-foreground">Featured</span>{" "}
            <span className="text-primary">Work</span>
          </h2>
          <p className="text-xl text-muted-foreground max-w-3xl mx-auto">
            A collection of projects that showcase my passion for creating 
            exceptional digital experiences.
          </p>
        </div>

        {/* Featured Project */}
        {featuredProject && (
          <div className="mb-20">
            <Card className="overflow-hidden border-border/50 hover:shadow-2xl transition-all duration-500 group">
              <div className="grid lg:grid-cols-2">
                <div className="relative overflow-hidden">
                  <ImageWithFallback
                    src={featuredProject.image}
                    alt={featuredProject.title}
                    className="w-full h-80 lg:h-full object-cover group-hover:scale-105 transition-transform duration-700"
                  />
                  <div className="absolute inset-0 bg-gradient-to-r from-primary/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300" />
                  <Badge className="absolute top-4 left-4 bg-primary text-primary-foreground">
                    Featured
                  </Badge>
                </div>
                
                <CardContent className="p-8 lg:p-12 flex flex-col justify-center space-y-6">
                  <div className="space-y-4">
                    <div className="flex items-center space-x-2">
                      <Badge variant="outline" className="text-primary border-primary">
                        {featuredProject.status}
                      </Badge>
                    </div>
                    <h3 className="text-3xl font-bold text-foreground">{featuredProject.title}</h3>
                    <p className="text-lg text-muted-foreground leading-relaxed">
                      {featuredProject.description}
                    </p>
                  </div>
                  
                  <div className="flex flex-wrap gap-2">
                    {featuredProject.technologies.map((tech, index) => (
                      <Badge key={index} variant="secondary" className="text-sm">
                        {tech}
                      </Badge>
                    ))}
                  </div>
                  
                  <div className="flex space-x-4">
                    <Button className="group bg-primary hover:bg-primary/90" asChild>
                      <a href={featuredProject.liveUrl} className="flex items-center">
                        View Live
                        <ArrowUpRight className="ml-2 h-4 w-4 group-hover:translate-x-1 group-hover:-translate-y-1 transition-transform" />
                      </a>
                    </Button>
                    <Button variant="outline" asChild>
                      <a href={featuredProject.githubUrl} className="flex items-center">
                        <Github className="mr-2 h-4 w-4" />
                        Code
                      </a>
                    </Button>
                  </div>
                </CardContent>
              </div>
            </Card>
          </div>
        )}

        {/* Category Filter */}
        <div className="flex flex-wrap justify-center gap-4 mb-12">
          {categories.map((category) => (
            <Button
              key={category.id}
              variant={activeCategory === category.id ? "default" : "outline"}
              onClick={() => setActiveCategory(category.id)}
              className={activeCategory === category.id ? "bg-primary hover:bg-primary/90" : ""}
            >
              {category.name}
            </Button>
          ))}
        </div>

        {/* Projects Grid */}
        <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
          {filteredProjects.filter(p => p.id !== 1).map((project) => (
            <Card key={project.id} className="group overflow-hidden hover:shadow-xl transition-all duration-300 border-border/50 hover:border-primary/20">
              <div className="relative overflow-hidden">
                <ImageWithFallback
                  src={project.image}
                  alt={project.title}
                  className="w-full h-64 object-cover group-hover:scale-105 transition-transform duration-300"
                />
                <div className="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center space-x-4">
                  <Button size="sm" variant="secondary" asChild>
                    <a href={project.liveUrl} className="flex items-center">
                      <ExternalLink className="h-4 w-4 mr-2" />
                      Live
                    </a>
                  </Button>
                  <Button size="sm" variant="outline" asChild>
                    <a href={project.githubUrl} className="flex items-center">
                      <Github className="h-4 w-4 mr-2" />
                      Code
                    </a>
                  </Button>
                </div>
                <Badge 
                  className={`absolute top-4 right-4 ${
                    project.status === 'Live' ? 'bg-green-500' : 
                    project.status === 'In Progress' ? 'bg-yellow-500' : 'bg-blue-500'
                  } text-white`}
                >
                  {project.status}
                </Badge>
              </div>
              
              <CardContent className="p-6 space-y-4">
                <h3 className="text-xl font-semibold text-foreground group-hover:text-primary transition-colors">
                  {project.title}
                </h3>
                <p className="text-muted-foreground text-sm leading-relaxed">
                  {project.description}
                </p>
                <div className="flex flex-wrap gap-2">
                  {project.technologies.map((tech, index) => (
                    <Badge key={index} variant="outline" className="text-xs">
                      {tech}
                    </Badge>
                  ))}
                </div>
              </CardContent>
            </Card>
          ))}
        </div>

        <div className="text-center mt-12">
          <Button variant="outline" size="lg" className="group">
            <a href="#contact" className="flex items-center">
              Let's Build Something Together
              <ArrowUpRight className="ml-2 h-4 w-4 group-hover:translate-x-1 group-hover:-translate-y-1 transition-transform" />
            </a>
          </Button>
        </div>
      </div>
    </section>
  );
}