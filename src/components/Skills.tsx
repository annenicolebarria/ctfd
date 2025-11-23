import { Card, CardContent } from "./ui/card";
import { Badge } from "./ui/badge";
import { Progress } from "./ui/progress";
import { 
  Palette, 
  Code, 
  Database, 
  Globe, 
  Smartphone,
  Zap,
  Brain,
  Heart
} from "lucide-react";

export function Skills() {
  const skillCategories = [
    {
      title: "Frontend Development",
      icon: Code,
      color: "text-blue-500",
      skills: [
        { name: "React/Next.js", level: 95, color: "bg-blue-500" },
        { name: "TypeScript", level: 90, color: "bg-blue-600" },
        { name: "Tailwind CSS", level: 88, color: "bg-cyan-500" },
        { name: "Vue.js", level: 75, color: "bg-green-500" }
      ]
    },
    {
      title: "Backend Development", 
      icon: Database,
      color: "text-green-500",
      skills: [
        { name: "Node.js", level: 85, color: "bg-green-500" },
        { name: "Python", level: 80, color: "bg-yellow-500" },
        { name: "PostgreSQL", level: 90, color: "bg-blue-700" },
        { name: "MongoDB", level: 75, color: "bg-green-600" }
      ]
    },
    {
      title: "Design & UI/UX",
      icon: Palette,
      color: "text-pink-500",
      skills: [
        { name: "Figma", level: 92, color: "bg-purple-500" },
        { name: "Adobe XD", level: 85, color: "bg-pink-500" },
        { name: "Prototyping", level: 88, color: "bg-indigo-500" },
        { name: "User Research", level: 80, color: "bg-rose-500" }
      ]
    },
    {
      title: "Tools & Others",
      icon: Zap,
      color: "text-yellow-500", 
      skills: [
        { name: "Git/GitHub", level: 95, color: "bg-gray-700" },
        { name: "Docker", level: 70, color: "bg-blue-400" },
        { name: "AWS", level: 75, color: "bg-orange-500" },
        { name: "Vercel", level: 90, color: "bg-gray-900" }
      ]
    }
  ];

  const softSkills = [
    { name: "Problem Solving", icon: Brain, description: "Analytical thinking and creative solutions" },
    { name: "Team Collaboration", icon: Heart, description: "Excellent communication and teamwork" },
    { name: "Project Management", icon: Globe, description: "Agile methodologies and time management" },
    { name: "User Experience", icon: Smartphone, description: "User-centered design approach" }
  ];

  return (
    <section id="skills" className="py-24 bg-gradient-to-b from-background to-accent/20">
      <div className="container mx-auto px-4 sm:px-6 lg:px-8">
        <div className="text-center space-y-4 mb-16">
          <h2 className="text-4xl lg:text-6xl font-bold">
            <span className="text-foreground">My</span>{" "}
            <span className="text-primary">Expertise</span>
          </h2>
          <p className="text-xl text-muted-foreground max-w-3xl mx-auto">
            A comprehensive skill set that spans the entire development lifecycle, 
            from concept to deployment.
          </p>
        </div>

        {/* Technical Skills Grid */}
        <div className="grid md:grid-cols-2 lg:grid-cols-4 gap-8 mb-16">
          {skillCategories.map((category, index) => {
            const IconComponent = category.icon;
            return (
              <Card key={index} className="group hover:shadow-xl transition-all duration-300 border-border/50 hover:border-primary/20 bg-card/50 backdrop-blur">
                <CardContent className="p-6 space-y-6">
                  <div className="flex items-center space-x-3">
                    <div className="w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                      <IconComponent className={`h-6 w-6 ${category.color}`} />
                    </div>
                    <h3 className="font-semibold text-foreground">{category.title}</h3>
                  </div>
                  
                  <div className="space-y-4">
                    {category.skills.map((skill, skillIndex) => (
                      <div key={skillIndex} className="space-y-2">
                        <div className="flex justify-between items-center">
                          <span className="text-sm font-medium text-foreground">{skill.name}</span>
                          <Badge variant="secondary" className="text-xs">{skill.level}%</Badge>
                        </div>
                        <Progress value={skill.level} className="h-2" />
                      </div>
                    ))}
                  </div>
                </CardContent>
              </Card>
            );
          })}
        </div>

        {/* Soft Skills */}
        <div className="space-y-8">
          <div className="text-center">
            <h3 className="text-2xl lg:text-3xl font-bold text-foreground mb-4">
              Beyond <span className="text-primary">Technical Skills</span>
            </h3>
            <p className="text-muted-foreground max-w-2xl mx-auto">
              The human skills that make technology meaningful and impactful.
            </p>
          </div>

          <div className="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
            {softSkills.map((skill, index) => {
              const IconComponent = skill.icon;
              return (
                <Card key={index} className="group hover:shadow-lg transition-all duration-300 border-border/50 hover:border-primary/20 text-center">
                  <CardContent className="p-6 space-y-4">
                    <div className="w-16 h-16 mx-auto rounded-full bg-primary/10 flex items-center justify-center group-hover:bg-primary/20 transition-colors duration-300">
                      <IconComponent className="h-8 w-8 text-primary" />
                    </div>
                    <div>
                      <h4 className="font-semibold text-foreground mb-2">{skill.name}</h4>
                      <p className="text-sm text-muted-foreground">{skill.description}</p>
                    </div>
                  </CardContent>
                </Card>
              );
            })}
          </div>
        </div>
      </div>
    </section>
  );
}