import { Card, CardContent } from "./ui/card";
import { Badge } from "./ui/badge";
import { ImageWithFallback } from "./figma/ImageWithFallback";
import { CheckCircle } from "lucide-react";

export function About() {
  const skills = [
    "React & Next.js",
    "TypeScript",
    "Node.js",
    "Tailwind CSS",
    "PostgreSQL",
    "AWS/Vercel",
    "UI/UX Design",
    "SEO Optimization"
  ];

  const achievements = [
    "5+ years of web development experience",
    "50+ successful projects delivered",
    "Certified in React and AWS",
    "Specializing in modern web technologies"
  ];

  return (
    <section id="about" className="py-16 lg:py-24 bg-muted/30">
      <div className="container mx-auto px-4 sm:px-6 lg:px-8">
        <div className="grid lg:grid-cols-2 gap-12 items-center">
          <div className="space-y-8">
            <div className="space-y-4">
              <h2 className="text-3xl lg:text-5xl font-bold text-foreground">
                About <span className="text-primary">DevCraft</span>
              </h2>
              <p className="text-lg text-muted-foreground">
                I'm a passionate full-stack developer with over 5 years of experience creating 
                exceptional digital experiences. My mission is to help businesses succeed online 
                through innovative web solutions.
              </p>
            </div>

            <div className="space-y-4">
              <h3 className="text-xl font-semibold text-foreground">Why Choose Me?</h3>
              <div className="space-y-3">
                {achievements.map((achievement, index) => (
                  <div key={index} className="flex items-center space-x-3">
                    <CheckCircle className="h-5 w-5 text-primary flex-shrink-0" />
                    <span className="text-muted-foreground">{achievement}</span>
                  </div>
                ))}
              </div>
            </div>

            <div className="space-y-4">
              <h3 className="text-xl font-semibold text-foreground">Technical Skills</h3>
              <div className="flex flex-wrap gap-2">
                {skills.map((skill, index) => (
                  <Badge key={index} variant="secondary" className="text-sm">
                    {skill}
                  </Badge>
                ))}
              </div>
            </div>
          </div>

          <div className="relative">
            <Card className="overflow-hidden">
              <CardContent className="p-0">
                <ImageWithFallback
                  src="https://images.unsplash.com/photo-1731951039706-0e793240bb32?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxwcm9mZXNzaW9uYWwlMjBkZXZlbG9wZXIlMjBwb3J0cmFpdHxlbnwxfHx8fDE3NTgxODExODR8MA&ixlib=rb-4.1.0&q=80&w=1080&utm_source=figma&utm_medium=referral"
                  alt="Professional developer"
                  className="w-full h-96 object-cover"
                />
              </CardContent>
            </Card>

            {/* Stats floating cards */}
            <div className="absolute -top-4 -right-4 bg-card border border-border rounded-lg p-4 shadow-lg">
              <div className="text-2xl font-bold text-primary">5+</div>
              <div className="text-sm text-muted-foreground">Years Experience</div>
            </div>
            
            <div className="absolute -bottom-4 -left-4 bg-card border border-border rounded-lg p-4 shadow-lg">
              <div className="text-2xl font-bold text-primary">50+</div>
              <div className="text-sm text-muted-foreground">Projects Completed</div>
            </div>
          </div>
        </div>

        {/* Process Section */}
        <div className="mt-16 lg:mt-24">
          <div className="text-center space-y-4 mb-12">
            <h3 className="text-2xl lg:text-3xl font-bold text-foreground">
              My <span className="text-primary">Process</span>
            </h3>
            <p className="text-muted-foreground max-w-2xl mx-auto">
              A proven methodology that ensures your project is delivered on time, 
              within budget, and exceeds expectations.
            </p>
          </div>

          <div className="grid md:grid-cols-4 gap-8">
            {[
              {
                step: "01",
                title: "Discovery",
                description: "Understanding your goals, target audience, and requirements through detailed consultation."
              },
              {
                step: "02",
                title: "Planning",
                description: "Creating wireframes, choosing technologies, and establishing project timeline."
              },
              {
                step: "03",
                title: "Development",
                description: "Building your website with clean code, responsive design, and modern technologies."
              },
              {
                step: "04",
                title: "Launch",
                description: "Testing, optimization, deployment, and providing ongoing support and maintenance."
              }
            ].map((process, index) => (
              <Card key={index} className="text-center border-border/50">
                <CardContent className="p-6 space-y-4">
                  <div className="text-3xl font-bold text-primary">{process.step}</div>
                  <h4 className="text-lg font-semibold text-foreground">{process.title}</h4>
                  <p className="text-sm text-muted-foreground">{process.description}</p>
                </CardContent>
              </Card>
            ))}
          </div>
        </div>
      </div>
    </section>
  );
}